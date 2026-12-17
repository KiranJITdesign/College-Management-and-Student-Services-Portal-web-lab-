<?php
/**
 * Student Admission & Registration Module API
 * GET:  Fetch admission summary by admission_id, application_no, or student_id
 * POST: Validate & insert new Student + Admission + StudentProfile, return saved summary
 */

declare(strict_types=1);

require_once __DIR__ . '/bootstrap.php';

function fetchAdmissionRecord(PDO $pdo, string $whereColumn, $value): ?array
{
    $allowed = ['a.admission_id', 'a.application_no', 's.student_id'];
    if (!in_array($whereColumn, $allowed, true)) {
        return null;
    }

    $stmt = $pdo->prepare(
        "SELECT
            a.admission_id,
            a.application_no,
            a.qualifying_exam,
            a.percentage_cgpa,
            a.study_mode,
            a.admission_status,
            a.remarks,
            a.applied_at,
            s.student_id,
            s.register_no,
            s.student_name,
            s.dob,
            s.gender,
            s.email,
            s.mobile,
            s.address,
            s.total_fee,
            c.course_id,
            c.course_code,
            c.course_name,
            c.department,
            c.duration_years
        FROM Admissions a
        INNER JOIN Students s ON a.student_id = s.student_id
        INNER JOIN Courses c ON a.course_id = c.course_id
        WHERE {$whereColumn} = ?
        ORDER BY a.admission_id DESC
        LIMIT 1"
    );
    $stmt->execute([$value]);
    $row = $stmt->fetch();
    return $row ?: null;
}

try {
    $pdo = getDbConnection();
    $method = $_SERVER['REQUEST_METHOD'] ?? 'GET';

    if ($method === 'GET') {
        $admissionId = cleanInput($_GET['admission_id'] ?? '');
        $applicationNo = cleanInput($_GET['application_no'] ?? '');
        $studentId = cleanInput($_GET['student_id'] ?? '');

        if ($admissionId !== '' && ctype_digit($admissionId)) {
            $record = fetchAdmissionRecord($pdo, 'a.admission_id', (int) $admissionId);
        } elseif ($applicationNo !== '') {
            $record = fetchAdmissionRecord($pdo, 'a.application_no', $applicationNo);
        } elseif ($studentId !== '' && ctype_digit($studentId)) {
            $record = fetchAdmissionRecord($pdo, 's.student_id', (int) $studentId);
        } else {
            jsonError('Please specify an admission ID, application number, or student ID.', 400);
        }

        if (!$record) {
            jsonError('Admission record not found.', 404);
        }

        jsonSuccess('Admission summary retrieved.', ['admission' => $record]);
    }

    if ($method === 'POST') {
        $input = getRequestData();

        $studentName = cleanInput($input['student_name'] ?? '');
        $dob = cleanInput($input['dob'] ?? '');
        $gender = cleanInput($input['gender'] ?? '');
        $email = strtolower(cleanInput($input['email'] ?? ''));
        $mobile = normalizePhone(cleanInput($input['mobile'] ?? ''));
        $address = cleanInput($input['address'] ?? '');
        $qualifyingExam = cleanInput($input['qualifying_exam'] ?? '');
        $percentageCgpa = cleanInput($input['percentage_cgpa'] ?? '');
        $courseIdRaw = cleanInput($input['course_id'] ?? '');
        $studyMode = cleanInput($input['study_mode'] ?? '');

        $errors = [];

        if (mb_strlen($studentName) < 2 || !preg_match('/^[\p{L}\s.\'-]+$/u', $studentName)) {
            $errors['student_name'] = 'Enter a valid full name (at least 2 characters, letters only).';
        }

        if (!isValidDateYmd($dob)) {
            $errors['dob'] = 'Enter a valid Date of Birth.';
        } else {
            $dobDate = new DateTime($dob);
            $today = new DateTime('today');
            $age = $dobDate->diff($today)->y;
            if ($dobDate >= $today || $age < 14 || $age > 90) {
                $errors['dob'] = 'Student age must be between 14 and 90 years.';
            }
        }

        if (!in_array($gender, ['Male', 'Female', 'Other'], true)) {
            $errors['gender'] = 'Select a valid gender.';
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = 'Enter a valid email address.';
        } else {
            $emailCheck = $pdo->prepare('SELECT 1 FROM Students WHERE email = ? LIMIT 1');
            $emailCheck->execute([$email]);
            if ($emailCheck->fetchColumn()) {
                $errors['email'] = 'This email address is already registered.';
            }
        }

        if (!isValidPhone($mobile)) {
            $errors['mobile'] = 'Enter a valid 10 to 15 digit mobile number.';
        }

        if (mb_strlen($address) < 5) {
            $errors['address'] = 'Enter a complete residential address (min 5 characters).';
        }

        if (mb_strlen($qualifyingExam) < 2) {
            $errors['qualifying_exam'] = 'Specify your qualifying examination.';
        }

        if ($percentageCgpa === '' || !preg_match('/^\d+(\.\d{1,2})?\s*(%|CGPA)?$/i', $percentageCgpa)) {
            $errors['percentage_cgpa'] = 'Enter valid Percentage or CGPA (e.g., 89.5% or 8.7 CGPA).';
        } else {
            $numericScore = (float) preg_replace('/[^0-9.]/', '', $percentageCgpa);
            if ($numericScore <= 0 || $numericScore > 100) {
                $errors['percentage_cgpa'] = 'Score must be greater than 0 and at most 100.';
            }
        }

        $course = null;
        if (!ctype_digit($courseIdRaw)) {
            $errors['course_id'] = 'Select a valid course.';
        } else {
            $cStmt = $pdo->prepare('SELECT course_id, course_name, total_fee FROM Courses WHERE course_id = ? LIMIT 1');
            $cStmt->execute([(int) $courseIdRaw]);
            $course = $cStmt->fetch();
            if (!$course) {
                $errors['course_id'] = 'Selected course does not exist.';
            }
        }

        if (!in_array($studyMode, ['Full-Time', 'Part-Time', 'Online', 'Hybrid'], true)) {
            $errors['study_mode'] = 'Select a valid preferred mode of study.';
        }

        if (!empty($errors)) {
            jsonError('Please fix the highlighted validation errors.', 422, $errors);
        }

        $pdo->beginTransaction();
        try {
            $registerNo = generateUniqueRef($pdo, 'Students', 'register_no', 'REG');
            $applicationNo = generateUniqueRef($pdo, 'Admissions', 'application_no', 'APP');

            $insertStudent = $pdo->prepare(
                'INSERT INTO Students
                    (register_no, student_name, dob, gender, email, mobile, address, course_id, study_mode, total_fee)
                 VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)'
            );
            $insertStudent->execute([
                $registerNo,
                $studentName,
                $dob,
                $gender,
                $email,
                $mobile,
                $address,
                (int) $course['course_id'],
                $studyMode,
                $course['total_fee'],
            ]);
            $newStudentId = (int) $pdo->lastInsertId();

            $insertAdmission = $pdo->prepare(
                'INSERT INTO Admissions
                    (application_no, student_id, qualifying_exam, percentage_cgpa, course_id, study_mode, admission_status, remarks)
                 VALUES (?, ?, ?, ?, ?, ?, ?, ?)'
            );
            $insertAdmission->execute([
                $applicationNo,
                $newStudentId,
                $qualifyingExam,
                $percentageCgpa,
                (int) $course['course_id'],
                $studyMode,
                'Pending',
                'Application submitted online; awaiting administrative verification.',
            ]);
            $newAdmissionId = (int) $pdo->lastInsertId();

            $insertProfile = $pdo->prepare(
                'INSERT INTO StudentProfiles (student_id, hostel_required) VALUES (?, ?)'
            );
            $insertProfile->execute([$newStudentId, 'No']);

            $pdo->commit();
        } catch (Throwable $txErr) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            throw $txErr;
        }

        $savedAdmission = fetchAdmissionRecord($pdo, 'a.admission_id', $newAdmissionId);

        jsonSuccess(
            "Admission application submitted! Application No: {$applicationNo} | Register No: {$registerNo}",
            ['admission' => $savedAdmission],
            201
        );
    }

    jsonError('Method not allowed.', 405);
} catch (Throwable $e) {
    jsonError('Admission processing error: ' . $e->getMessage(), 500);
}
