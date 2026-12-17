<?php
/**
 * Shared API Helpers: JSON responses, sanitization, validation, and student summary query.
 */

declare(strict_types=1);

require_once __DIR__ . '/../config/db.php';

header('Content-Type: application/json; charset=utf-8');

function jsonSuccess(string $message, $data = null, int $status = 200): void
{
    http_response_code($status);
    echo json_encode([
        'success' => true,
        'message' => $message,
        'data' => $data,
    ], JSON_UNESCAPED_UNICODE);
    exit;
}

function jsonError(string $message, int $status = 400, array $errors = []): void
{
    http_response_code($status);
    echo json_encode([
        'success' => false,
        'message' => $message,
        'errors' => $errors,
    ], JSON_UNESCAPED_UNICODE);
    exit;
}

function cleanInput($value): string
{
    if (!is_string($value) && !is_numeric($value)) {
        return '';
    }
    $str = trim((string) $value);
    $str = strip_tags($str);
    return preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F\x7F]/u', '', $str) ?? '';
}

function getRequestData(): array
{
    if (!empty($_POST)) {
        return $_POST;
    }
    $raw = file_get_contents('php://input');
    if (is_string($raw) && trim($raw) !== '') {
        $decoded = json_decode($raw, true);
        if (is_array($decoded)) {
            return $decoded;
        }
        parse_str($raw, $parsed);
        if (is_array($parsed)) {
            return $parsed;
        }
    }
    return [];
}

function isValidDateYmd(string $date): bool
{
    if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $date)) {
        return false;
    }
    $dt = DateTime::createFromFormat('Y-m-d', $date);
    return $dt !== false && $dt->format('Y-m-d') === $date;
}

function normalizePhone(string $phone): string
{
    return preg_replace('/[\s\-().]/', '', $phone) ?? '';
}

function isValidPhone(string $phone): bool
{
    $normalized = normalizePhone($phone);
    return (bool) preg_match('/^\+?[0-9]{10,15}$/', $normalized);
}

function generateUniqueRef(PDO $pdo, string $table, string $column, string $prefix): string
{
    $year = date('Y');
    $basePrefix = $prefix . '-' . $year . '-';
    $stmt = $pdo->prepare(
        "SELECT {$column} FROM {$table} WHERE {$column} LIKE ? ORDER BY {$column} DESC LIMIT 1"
    );
    $stmt->execute([$basePrefix . '%']);
    $last = $stmt->fetchColumn();

    $nextNum = 1;
    if (is_string($last) && preg_match('/-(\d+)$/', $last, $matches)) {
        $nextNum = ((int) $matches[1]) + 1;
    }

    // Verify uniqueness in case of concurrent requests
    for ($attempt = 0; $attempt < 10; $attempt++) {
        $candidate = $basePrefix . str_pad((string) ($nextNum + $attempt), 4, '0', STR_PAD_LEFT);
        $check = $pdo->prepare("SELECT 1 FROM {$table} WHERE {$column} = ? LIMIT 1");
        $check->execute([$candidate]);
        if (!$check->fetchColumn()) {
            return $candidate;
        }
    }

    return $basePrefix . strtoupper(substr(bin2hex(random_bytes(3)), 0, 6));
}

function resolveStudentId(PDO $pdo, $requestedId): ?int
{
    if ($requestedId !== null && $requestedId !== '' && ctype_digit((string) $requestedId)) {
        $id = (int) $requestedId;
        $stmt = $pdo->prepare('SELECT student_id FROM Students WHERE student_id = ? LIMIT 1');
        $stmt->execute([$id]);
        if ($stmt->fetchColumn()) {
            return $id;
        }
    }

    $stmt = $pdo->query('SELECT student_id FROM Students ORDER BY student_id ASC LIMIT 1');
    $first = $stmt->fetchColumn();
    return $first !== false ? (int) $first : null;
}

function getStudentSummary(PDO $pdo, int $studentId): ?array
{
    $stmt = $pdo->prepare(
        'SELECT
            s.student_id,
            s.register_no,
            s.student_name,
            s.dob,
            s.gender,
            s.email,
            s.mobile,
            s.address,
            s.course_id,
            s.study_mode,
            s.total_fee,
            s.created_at,
            c.course_code,
            c.course_name,
            c.department,
            c.duration_years,
            a.admission_id,
            a.application_no,
            a.qualifying_exam,
            a.percentage_cgpa,
            a.admission_status,
            a.remarks AS admission_remarks,
            a.applied_at,
            p.guardian_name,
            p.guardian_phone,
            p.blood_group,
            p.emergency_contact,
            p.hostel_required,
            p.bio_notes,
            p.updated_at AS profile_updated_at
        FROM Students s
        INNER JOIN Courses c ON s.course_id = c.course_id
        LEFT JOIN Admissions a ON a.student_id = s.student_id
        LEFT JOIN StudentProfiles p ON p.student_id = s.student_id
        WHERE s.student_id = ?
        ORDER BY a.admission_id DESC
        LIMIT 1'
    );
    $stmt->execute([$studentId]);
    $student = $stmt->fetch();
    if (!$student) {
        return null;
    }

    $feeStmt = $pdo->prepare(
        "SELECT
            COALESCE(SUM(CASE WHEN payment_status = 'Completed' THEN amount_paid ELSE 0 END), 0) AS amount_paid,
            COUNT(*) AS payment_count
        FROM FeePayments
        WHERE student_id = ?"
    );
    $feeStmt->execute([$studentId]);
    $feeRow = $feeStmt->fetch() ?: ['amount_paid' => 0, 'payment_count' => 0];

    $totalFee = (float) $student['total_fee'];
    $amountPaid = (float) $feeRow['amount_paid'];
    $pendingFee = max(0.0, round($totalFee - $amountPaid, 2));

    $leaveStmt = $pdo->prepare(
        "SELECT
            COUNT(*) AS total_leaves,
            SUM(CASE WHEN leave_status = 'Pending' THEN 1 ELSE 0 END) AS pending_leaves,
            SUM(CASE WHEN leave_status = 'Approved' THEN 1 ELSE 0 END) AS approved_leaves,
            SUM(CASE WHEN leave_status = 'Rejected' THEN 1 ELSE 0 END) AS rejected_leaves
        FROM LeaveApplications
        WHERE student_id = ?"
    );
    $leaveStmt->execute([$studentId]);
    $leaveCounts = $leaveStmt->fetch() ?: [];

    $latestLeaveStmt = $pdo->prepare(
        'SELECT leave_ref_no, leave_type, start_date, end_date, leave_status
         FROM LeaveApplications
         WHERE student_id = ?
         ORDER BY leave_id DESC
         LIMIT 1'
    );
    $latestLeaveStmt->execute([$studentId]);
    $latestLeave = $latestLeaveStmt->fetch() ?: null;

    $student['total_fee'] = number_format($totalFee, 2, '.', '');
    $student['amount_paid'] = number_format($amountPaid, 2, '.', '');
    $student['pending_fee'] = number_format($pendingFee, 2, '.', '');
    $student['payment_count'] = (int) $feeRow['payment_count'];
    $student['leave_summary'] = [
        'total' => (int) ($leaveCounts['total_leaves'] ?? 0),
        'pending' => (int) ($leaveCounts['pending_leaves'] ?? 0),
        'approved' => (int) ($leaveCounts['approved_leaves'] ?? 0),
        'rejected' => (int) ($leaveCounts['rejected_leaves'] ?? 0),
        'latest' => $latestLeave,
    ];

    return $student;
}
