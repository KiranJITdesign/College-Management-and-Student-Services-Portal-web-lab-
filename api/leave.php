<?php
/**
 * Leave Application Module API
 * GET:    Retrieve leave applications for student or a single leave record by leave_id
 * POST:   Create a new leave request, update status (demo review), or withdraw pending request
 * DELETE: Withdraw (delete) a pending leave application
 */

declare(strict_types=1);

require_once __DIR__ . '/bootstrap.php';

function handleLeaveDelete(PDO $pdo, int $leaveId): void
{
    $stmt = $pdo->prepare('SELECT leave_id, leave_ref_no, leave_status FROM LeaveApplications WHERE leave_id = ? LIMIT 1');
    $stmt->execute([$leaveId]);
    $leave = $stmt->fetch();

    if (!$leave) {
        jsonError('Leave application not found.', 404);
    }
    if ($leave['leave_status'] !== 'Pending') {
        jsonError('Only Pending leave applications can be withdrawn.', 400);
    }

    $del = $pdo->prepare('DELETE FROM LeaveApplications WHERE leave_id = ?');
    $del->execute([$leaveId]);

    jsonSuccess("Leave application {$leave['leave_ref_no']} has been withdrawn.", [
        'deleted_leave_id' => $leaveId,
    ]);
}

try {
    $pdo = getDbConnection();
    $method = $_SERVER['REQUEST_METHOD'] ?? 'GET';

    if ($method === 'GET') {
        $leaveId = cleanInput($_GET['leave_id'] ?? '');
        if ($leaveId !== '' && ctype_digit($leaveId)) {
            $stmt = $pdo->prepare(
                'SELECT
                    l.leave_id,
                    l.leave_ref_no,
                    l.leave_type,
                    l.start_date,
                    l.end_date,
                    l.reason,
                    l.leave_status,
                    l.applied_at,
                    DATEDIFF(l.end_date, l.start_date) + 1 AS total_days,
                    s.student_id,
                    s.register_no,
                    s.student_name,
                    s.email,
                    c.course_name
                FROM LeaveApplications l
                INNER JOIN Students s ON l.student_id = s.student_id
                INNER JOIN Courses c ON s.course_id = c.course_id
                WHERE l.leave_id = ?
                LIMIT 1'
            );
            $stmt->execute([(int) $leaveId]);
            $leave = $stmt->fetch();
            if (!$leave) {
                jsonError('Leave application not found.', 404);
            }
            jsonSuccess('Leave application details retrieved.', ['leave' => $leave]);
        }

        $studentId = resolveStudentId($pdo, $_GET['student_id'] ?? null);
        if ($studentId === null) {
            jsonSuccess('No student records found.', ['leaves' => []]);
        }

        $stmt = $pdo->prepare(
            'SELECT
                l.leave_id,
                l.leave_ref_no,
                l.leave_type,
                l.start_date,
                l.end_date,
                l.reason,
                l.leave_status,
                l.applied_at,
                DATEDIFF(l.end_date, l.start_date) + 1 AS total_days,
                s.register_no,
                s.student_name
            FROM LeaveApplications l
            INNER JOIN Students s ON l.student_id = s.student_id
            WHERE l.student_id = ?
            ORDER BY l.leave_id DESC'
        );
        $stmt->execute([$studentId]);
        $leaves = $stmt->fetchAll();

        jsonSuccess('Leave applications loaded.', ['leaves' => $leaves]);
    }

    if ($method === 'DELETE') {
        $input = getRequestData();
        $leaveIdRaw = cleanInput($_GET['leave_id'] ?? ($input['leave_id'] ?? ''));
        if (!ctype_digit($leaveIdRaw)) {
            jsonError('Valid leave_id is required.', 400);
        }
        handleLeaveDelete($pdo, (int) $leaveIdRaw);
    }

    if ($method === 'POST') {
        $input = getRequestData();
        $action = cleanInput($input['action'] ?? 'create');

        if ($action === 'delete') {
            $leaveIdRaw = cleanInput($input['leave_id'] ?? '');
            if (!ctype_digit($leaveIdRaw)) {
                jsonError('Valid leave_id is required.', 400);
            }
            handleLeaveDelete($pdo, (int) $leaveIdRaw);
        }

        if ($action === 'update_status') {
            $leaveIdRaw = cleanInput($input['leave_id'] ?? '');
            $newStatus = cleanInput($input['leave_status'] ?? '');
            if (!ctype_digit($leaveIdRaw) || !in_array($newStatus, ['Pending', 'Approved', 'Rejected'], true)) {
                jsonError('Invalid leave status update request.', 422);
            }
            $upd = $pdo->prepare('UPDATE LeaveApplications SET leave_status = ? WHERE leave_id = ?');
            $upd->execute([$newStatus, (int) $leaveIdRaw]);
            if ($upd->rowCount() === 0) {
                $exists = $pdo->prepare('SELECT 1 FROM LeaveApplications WHERE leave_id = ?');
                $exists->execute([(int) $leaveIdRaw]);
                if (!$exists->fetchColumn()) {
                    jsonError('Leave application not found.', 404);
                }
            }
            jsonSuccess("Leave application status updated to {$newStatus}.", [
                'leave_id' => (int) $leaveIdRaw,
                'leave_status' => $newStatus,
            ]);
        }

        // Default action: create new leave request
        $registerNo = strtoupper(cleanInput($input['register_no'] ?? ''));
        $studentIdRaw = cleanInput($input['student_id'] ?? '');
        $leaveType = cleanInput($input['leave_type'] ?? '');
        $startDate = cleanInput($input['start_date'] ?? '');
        $endDate = cleanInput($input['end_date'] ?? '');
        $reason = cleanInput($input['reason'] ?? '');

        $errors = [];
        $allowedTypes = ['Medical Leave', 'Personal Leave', 'On-Duty / Academic', 'Emergency Leave'];

        $student = null;
        if ($registerNo !== '') {
            $sStmt = $pdo->prepare('SELECT student_id, register_no, student_name FROM Students WHERE register_no = ? LIMIT 1');
            $sStmt->execute([$registerNo]);
            $student = $sStmt->fetch();
        } elseif ($studentIdRaw !== '' && ctype_digit($studentIdRaw)) {
            $sStmt = $pdo->prepare('SELECT student_id, register_no, student_name FROM Students WHERE student_id = ? LIMIT 1');
            $sStmt->execute([(int) $studentIdRaw]);
            $student = $sStmt->fetch();
        }

        if (!$student) {
            $errors['register_no'] = 'No student found with that Register Number.';
        }

        if (!in_array($leaveType, $allowedTypes, true)) {
            $errors['leave_type'] = 'Select a valid leave type.';
        }

        if (!isValidDateYmd($startDate)) {
            $errors['start_date'] = 'Enter a valid start date.';
        }
        if (!isValidDateYmd($endDate)) {
            $errors['end_date'] = 'Enter a valid end date.';
        }
        if (isValidDateYmd($startDate) && isValidDateYmd($endDate) && $endDate < $startDate) {
            $errors['end_date'] = 'End date cannot be earlier than start date.';
        }

        if (mb_strlen($reason) < 5) {
            $errors['reason'] = 'Provide a clear reason for leave (min 5 characters).';
        }

        if (!empty($errors)) {
            jsonError('Please fix the leave form validation errors.', 422, $errors);
        }

        $leaveRefNo = generateUniqueRef($pdo, 'LeaveApplications', 'leave_ref_no', 'LV');

        $insert = $pdo->prepare(
            'INSERT INTO LeaveApplications
                (leave_ref_no, student_id, leave_type, start_date, end_date, reason, leave_status)
             VALUES (?, ?, ?, ?, ?, ?, ?)'
        );
        $insert->execute([
            $leaveRefNo,
            (int) $student['student_id'],
            $leaveType,
            $startDate,
            $endDate,
            $reason,
            'Pending',
        ]);
        $newLeaveId = (int) $pdo->lastInsertId();

        $fetch = $pdo->prepare(
            'SELECT
                l.leave_id,
                l.leave_ref_no,
                l.leave_type,
                l.start_date,
                l.end_date,
                l.reason,
                l.leave_status,
                l.applied_at,
                DATEDIFF(l.end_date, l.start_date) + 1 AS total_days,
                s.student_id,
                s.register_no,
                s.student_name
            FROM LeaveApplications l
            INNER JOIN Students s ON l.student_id = s.student_id
            WHERE l.leave_id = ?
            LIMIT 1'
        );
        $fetch->execute([$newLeaveId]);
        $savedLeave = $fetch->fetch();

        jsonSuccess(
            "Leave request submitted! Reference No: {$leaveRefNo} (Status: Pending)",
            ['leave' => $savedLeave],
            201
        );
    }

    jsonError('Method not allowed.', 405);
} catch (Throwable $e) {
    jsonError('Leave application error: ' . $e->getMessage(), 500);
}
