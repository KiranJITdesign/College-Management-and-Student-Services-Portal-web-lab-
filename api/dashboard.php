<?php
/**
 * Dashboard & Reference Data API
 * GET: Returns list of students, courses, active student summary, and recent activity.
 */

declare(strict_types=1);

require_once __DIR__ . '/bootstrap.php';

try {
    $pdo = getDbConnection();

    $courses = $pdo->query(
        'SELECT course_id, course_code, course_name, department, duration_years, total_fee
         FROM Courses
         ORDER BY course_id ASC'
    )->fetchAll();

    $students = $pdo->query(
        'SELECT s.student_id, s.register_no, s.student_name, c.course_code, c.course_name
         FROM Students s
         INNER JOIN Courses c ON s.course_id = c.course_id
         ORDER BY s.student_id ASC'
    )->fetchAll();

    $activeStudentId = resolveStudentId($pdo, $_GET['student_id'] ?? null);
    $summary = $activeStudentId !== null ? getStudentSummary($pdo, $activeStudentId) : null;

    $recentPayments = [];
    $recentLeaves = [];
    if ($activeStudentId !== null) {
        $pStmt = $pdo->prepare(
            'SELECT payment_id, receipt_no, amount_paid, payment_method, payment_status, paid_at
             FROM FeePayments
             WHERE student_id = ?
             ORDER BY payment_id DESC
             LIMIT 4'
        );
        $pStmt->execute([$activeStudentId]);
        $recentPayments = $pStmt->fetchAll();

        $lStmt = $pdo->prepare(
            'SELECT leave_id, leave_ref_no, leave_type, start_date, end_date, leave_status, applied_at
             FROM LeaveApplications
             WHERE student_id = ?
             ORDER BY leave_id DESC
             LIMIT 4'
        );
        $lStmt->execute([$activeStudentId]);
        $recentLeaves = $lStmt->fetchAll();
    }

    jsonSuccess('Dashboard data loaded.', [
        'courses' => $courses,
        'students' => $students,
        'active_student_id' => $activeStudentId,
        'summary' => $summary,
        'recent_payments' => $recentPayments,
        'recent_leaves' => $recentLeaves,
    ]);
} catch (Throwable $e) {
    jsonError('Database connection error: ' . $e->getMessage(), 500);
}
