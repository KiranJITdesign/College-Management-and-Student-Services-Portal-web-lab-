<?php
/**
 * Application and Request Status Module API
 * GET:  Retrieve admission details, fee payment records, and leave records for student (or all)
 * POST: Update admission status (demo review action)
 */

declare(strict_types=1);

require_once __DIR__ . '/bootstrap.php';

function fetchStatusRecords(PDO $pdo, ?int $studentId): array
{
    $whereClause = $studentId !== null ? ' WHERE s.student_id = ?' : '';
    $params = $studentId !== null ? [$studentId] : [];

    $aStmt = $pdo->prepare(
        'SELECT a.admission_id, a.application_no, a.qualifying_exam, a.percentage_cgpa,
                a.study_mode, a.admission_status, a.applied_at,
                s.student_id, s.register_no, s.student_name, c.course_code, c.course_name
         FROM Admissions a
         INNER JOIN Students s ON a.student_id = s.student_id
         INNER JOIN Courses c ON a.course_id = c.course_id'
        . $whereClause . ' ORDER BY a.admission_id DESC'
    );
    $aStmt->execute($params);

    $pStmt = $pdo->prepare(
        'SELECT fp.payment_id, fp.receipt_no, fp.amount_paid, fp.payment_method,
                fp.transaction_ref, fp.payment_status, fp.paid_at,
                s.student_id, s.register_no, s.student_name
         FROM FeePayments fp
         INNER JOIN Students s ON fp.student_id = s.student_id'
        . $whereClause . ' ORDER BY fp.payment_id DESC'
    );
    $pStmt->execute($params);

    $lStmt = $pdo->prepare(
        'SELECT l.leave_id, l.leave_ref_no, l.leave_type, l.start_date, l.end_date,
                l.leave_status, l.applied_at,
                DATEDIFF(l.end_date, l.start_date) + 1 AS total_days,
                s.student_id, s.register_no, s.student_name
         FROM LeaveApplications l
         INNER JOIN Students s ON l.student_id = s.student_id'
        . $whereClause . ' ORDER BY l.leave_id DESC'
    );
    $lStmt->execute($params);

    return [
        'admissions' => $aStmt->fetchAll(),
        'payments' => $pStmt->fetchAll(),
        'leaves' => $lStmt->fetchAll(),
    ];
}

try {
    $pdo = getDbConnection();
    $method = $_SERVER['REQUEST_METHOD'] ?? 'GET';

    if ($method === 'POST') {
        $input = getRequestData();
        $action = cleanInput($input['action'] ?? '');

        if ($action === 'update_admission_status') {
            $admissionIdRaw = cleanInput($input['admission_id'] ?? '');
            $newStatus = cleanInput($input['admission_status'] ?? '');

            if (!ctype_digit($admissionIdRaw) || !in_array($newStatus, ['Pending', 'Approved', 'Rejected'], true)) {
                jsonError('Invalid admission status update request.', 422);
            }

            $remarksMap = [
                'Approved' => 'Documents verified and admission approved.',
                'Rejected' => 'Application declined during review.',
                'Pending' => 'Application placed under administrative review.',
            ];

            $upd = $pdo->prepare(
                'UPDATE Admissions SET admission_status = ?, remarks = ? WHERE admission_id = ?'
            );
            $upd->execute([$newStatus, $remarksMap[$newStatus], (int) $admissionIdRaw]);

            jsonSuccess("Admission status updated to {$newStatus}.", [
                'admission_id' => (int) $admissionIdRaw,
                'admission_status' => $newStatus,
            ]);
        }

        jsonError('Unsupported action.', 400);
    }

    if ($method === 'GET') {
        $scope = cleanInput($_GET['scope'] ?? 'student');
        if ($scope === 'all') {
            $records = fetchStatusRecords($pdo, null);
            jsonSuccess('All student status records retrieved.', array_merge(['scope' => 'all'], $records));
        }

        $studentId = resolveStudentId($pdo, $_GET['student_id'] ?? null);
        if ($studentId === null) {
            jsonSuccess('No student records found.', [
                'scope' => 'student',
                'admissions' => [],
                'payments' => [],
                'leaves' => [],
            ]);
        }

        $records = fetchStatusRecords($pdo, $studentId);
        jsonSuccess('Student status records retrieved.', array_merge(['scope' => 'student'], $records));
    }

    jsonError('Method not allowed.', 405);
} catch (Throwable $e) {
    jsonError('Status lookup error: ' . $e->getMessage(), 500);
}
