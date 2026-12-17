<?php
/**
 * Student Profile Module API
 * GET:  Retrieve complete student personal, contact, course, academic, and extended profile details
 * POST: Validate and update editable profile information in Students and StudentProfiles
 */

declare(strict_types=1);

require_once __DIR__ . '/bootstrap.php';

try {
    $pdo = getDbConnection();
    $method = $_SERVER['REQUEST_METHOD'] ?? 'GET';

    if ($method === 'GET') {
        $studentId = resolveStudentId($pdo, $_GET['student_id'] ?? null);
        if ($studentId === null) {
            jsonSuccess('No student profile found.', ['profile' => null]);
        }

        $profile = getStudentSummary($pdo, $studentId);
        jsonSuccess('Student profile loaded.', ['profile' => $profile]);
    }

    if ($method === 'POST') {
        $input = getRequestData();
        $studentIdRaw = cleanInput($input['student_id'] ?? '');
        $email = strtolower(cleanInput($input['email'] ?? ''));
        $mobile = normalizePhone(cleanInput($input['mobile'] ?? ''));
        $address = cleanInput($input['address'] ?? '');
        $guardianName = cleanInput($input['guardian_name'] ?? '');
        $guardianPhone = normalizePhone(cleanInput($input['guardian_phone'] ?? ''));
        $bloodGroup = strtoupper(cleanInput($input['blood_group'] ?? ''));
        $emergencyContact = cleanInput($input['emergency_contact'] ?? '');
        $hostelRequired = cleanInput($input['hostel_required'] ?? 'No');
        $bioNotes = cleanInput($input['bio_notes'] ?? '');

        $errors = [];

        if (!ctype_digit($studentIdRaw)) {
            $errors['student_id'] = 'Valid student selection is required.';
        } else {
            $sCheck = $pdo->prepare('SELECT student_id FROM Students WHERE student_id = ? LIMIT 1');
            $sCheck->execute([(int) $studentIdRaw]);
            if (!$sCheck->fetchColumn()) {
                jsonError('Student record not found.', 404);
            }
        }

        $studentId = (int) $studentIdRaw;

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = 'Enter a valid email address.';
        } else {
            $dupEmail = $pdo->prepare('SELECT 1 FROM Students WHERE email = ? AND student_id <> ? LIMIT 1');
            $dupEmail->execute([$email, $studentId]);
            if ($dupEmail->fetchColumn()) {
                $errors['email'] = 'This email is already assigned to another student.';
            }
        }

        if (!isValidPhone($mobile)) {
            $errors['mobile'] = 'Enter a valid 10 to 15 digit mobile number.';
        }

        if (mb_strlen($address) < 5) {
            $errors['address'] = 'Address must be at least 5 characters long.';
        }

        if ($guardianPhone !== '' && !isValidPhone($guardianPhone)) {
            $errors['guardian_phone'] = 'Enter a valid 10 to 15 digit guardian phone number or leave blank.';
        }

        $allowedBloodGroups = ['', 'A+', 'A-', 'B+', 'B-', 'AB+', 'AB-', 'O+', 'O-'];
        if (!in_array($bloodGroup, $allowedBloodGroups, true)) {
            $errors['blood_group'] = 'Select a valid blood group.';
        }

        if (!in_array($hostelRequired, ['Yes', 'No'], true)) {
            $errors['hostel_required'] = 'Select Yes or No for hostel requirement.';
        }

        if (!empty($errors)) {
            jsonError('Please fix the profile validation errors.', 422, $errors);
        }

        $pdo->beginTransaction();
        try {
            $updStudent = $pdo->prepare(
                'UPDATE Students SET email = ?, mobile = ?, address = ? WHERE student_id = ?'
            );
            $updStudent->execute([$email, $mobile, $address, $studentId]);

            $upsertProfile = $pdo->prepare(
                'INSERT INTO StudentProfiles
                    (student_id, guardian_name, guardian_phone, blood_group, emergency_contact, hostel_required, bio_notes)
                 VALUES (?, ?, ?, ?, ?, ?, ?)
                 ON DUPLICATE KEY UPDATE
                    guardian_name = VALUES(guardian_name),
                    guardian_phone = VALUES(guardian_phone),
                    blood_group = VALUES(blood_group),
                    emergency_contact = VALUES(emergency_contact),
                    hostel_required = VALUES(hostel_required),
                    bio_notes = VALUES(bio_notes)'
            );
            $upsertProfile->execute([
                $studentId,
                $guardianName !== '' ? $guardianName : null,
                $guardianPhone !== '' ? $guardianPhone : null,
                $bloodGroup !== '' ? $bloodGroup : null,
                $emergencyContact !== '' ? $emergencyContact : null,
                $hostelRequired,
                $bioNotes !== '' ? $bioNotes : null,
            ]);

            $pdo->commit();
        } catch (Throwable $txErr) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            throw $txErr;
        }

        $updatedProfile = getStudentSummary($pdo, $studentId);
        jsonSuccess('Student profile updated successfully.', ['profile' => $updatedProfile]);
    }

    jsonError('Method not allowed.', 405);
} catch (Throwable $e) {
    jsonError('Profile update error: ' . $e->getMessage(), 500);
}
