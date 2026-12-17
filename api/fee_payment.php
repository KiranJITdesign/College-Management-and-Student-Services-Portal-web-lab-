<?php
/**
 * Fee Payment Module API (Simulated - No Real Payment Gateway)
 * GET:  Fetch student fee summary & history, or specific receipt by payment_id / receipt_no
 * POST: Validate payment amount & method, insert simulated payment, return updated summary & receipt
 */

declare(strict_types=1);

require_once __DIR__ . '/bootstrap.php';

function fetchFeeReceipt(PDO $pdo, string $whereColumn, $value): ?array
{
    $allowed = ['fp.payment_id', 'fp.receipt_no'];
    if (!in_array($whereColumn, $allowed, true)) {
        return null;
    }

    $stmt = $pdo->prepare(
        "SELECT
            fp.payment_id,
            fp.receipt_no,
            fp.amount_paid,
            fp.payment_method,
            fp.transaction_ref,
            fp.payment_status,
            fp.notes,
            fp.paid_at,
            s.student_id,
            s.register_no,
            s.student_name,
            s.email,
            s.mobile,
            s.total_fee,
            c.course_code,
            c.course_name,
            c.department
        FROM FeePayments fp
        INNER JOIN Students s ON fp.student_id = s.student_id
        INNER JOIN Courses c ON s.course_id = c.course_id
        WHERE {$whereColumn} = ?
        LIMIT 1"
    );
    $stmt->execute([$value]);
    $receipt = $stmt->fetch();
    if (!$receipt) {
        return null;
    }

    $summary = getStudentSummary($pdo, (int) $receipt['student_id']);
    $receipt['total_paid_to_date'] = $summary['amount_paid'] ?? $receipt['amount_paid'];
    $receipt['pending_fee'] = $summary['pending_fee'] ?? '0.00';
    return $receipt;
}

try {
    $pdo = getDbConnection();
    $method = $_SERVER['REQUEST_METHOD'] ?? 'GET';

    if ($method === 'GET') {
        $paymentId = cleanInput($_GET['payment_id'] ?? '');
        $receiptNo = cleanInput($_GET['receipt_no'] ?? '');

        if ($paymentId !== '' || $receiptNo !== '') {
            $receipt = ($paymentId !== '' && ctype_digit($paymentId))
                ? fetchFeeReceipt($pdo, 'fp.payment_id', (int) $paymentId)
                : fetchFeeReceipt($pdo, 'fp.receipt_no', $receiptNo);

            if (!$receipt) {
                jsonError('Payment receipt not found.', 404);
            }
            jsonSuccess('Payment receipt retrieved.', ['receipt' => $receipt]);
        }

        $studentId = resolveStudentId($pdo, $_GET['student_id'] ?? null);
        if ($studentId === null) {
            jsonSuccess('No student records found.', ['summary' => null, 'payments' => []]);
        }

        $summary = getStudentSummary($pdo, $studentId);
        $pStmt = $pdo->prepare(
            'SELECT payment_id, receipt_no, amount_paid, payment_method, transaction_ref, payment_status, notes, paid_at
             FROM FeePayments
             WHERE student_id = ?
             ORDER BY payment_id DESC'
        );
        $pStmt->execute([$studentId]);

        jsonSuccess('Fee details retrieved.', [
            'summary' => $summary,
            'payments' => $pStmt->fetchAll(),
        ]);
    }

    if ($method === 'POST') {
        $input = getRequestData();
        $studentIdRaw = cleanInput($input['student_id'] ?? '');
        $amountRaw = cleanInput($input['amount_paid'] ?? '');
        $paymentMethod = cleanInput($input['payment_method'] ?? '');
        $notes = cleanInput($input['notes'] ?? '');

        $errors = [];
        $allowedMethods = ['UPI', 'Debit Card', 'Credit Card', 'Net Banking', 'Bank Challan'];

        if (!ctype_digit($studentIdRaw)) {
            $errors['student_id'] = 'Select a valid student.';
        }
        if (!is_numeric($amountRaw) || (float) $amountRaw <= 0) {
            $errors['amount_paid'] = 'Enter a payment amount greater than zero.';
        }
        if (!in_array($paymentMethod, $allowedMethods, true)) {
            $errors['payment_method'] = 'Select a valid payment method.';
        }

        if (!empty($errors)) {
            jsonError('Invalid fee payment request.', 422, $errors);
        }

        $studentId = (int) $studentIdRaw;
        $amount = round((float) $amountRaw, 2);

        $pdo->beginTransaction();
        try {
            $sStmt = $pdo->prepare('SELECT student_id, total_fee FROM Students WHERE student_id = ? FOR UPDATE');
            $sStmt->execute([$studentId]);
            $student = $sStmt->fetch();
            if (!$student) {
                $pdo->rollBack();
                jsonError('Student record not found.', 404);
            }

            $paidStmt = $pdo->prepare(
                "SELECT COALESCE(SUM(CASE WHEN payment_status = 'Completed' THEN amount_paid ELSE 0 END), 0)
                 FROM FeePayments
                 WHERE student_id = ?"
            );
            $paidStmt->execute([$studentId]);
            $alreadyPaid = (float) $paidStmt->fetchColumn();
            $pendingFee = max(0.0, round(((float) $student['total_fee']) - $alreadyPaid, 2));

            if ($pendingFee <= 0) {
                $pdo->rollBack();
                jsonError('All fees are already paid for this student.', 400);
            }

            if ($amount > $pendingFee) {
                $pdo->rollBack();
                jsonError(
                    'Payment amount exceeds the pending fee of ₹' . number_format($pendingFee, 2) . '.',
                    422,
                    ['amount_paid' => 'Amount cannot exceed pending fee (₹' . number_format($pendingFee, 2) . ').']
                );
            }

            $receiptNo = generateUniqueRef($pdo, 'FeePayments', 'receipt_no', 'RCPT');
            $txnRef = 'TXN-SIM-' . strtoupper(substr(bin2hex(random_bytes(4)), 0, 8));

            $insert = $pdo->prepare(
                'INSERT INTO FeePayments
                    (receipt_no, student_id, amount_paid, payment_method, transaction_ref, payment_status, notes)
                 VALUES (?, ?, ?, ?, ?, ?, ?)'
            );
            $insert->execute([
                $receiptNo,
                $studentId,
                number_format($amount, 2, '.', ''),
                $paymentMethod,
                $txnRef,
                'Completed',
                $notes !== '' ? $notes : 'Simulated Portal Fee Payment',
            ]);
            $newPaymentId = (int) $pdo->lastInsertId();

            $pdo->commit();
        } catch (Throwable $txErr) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            throw $txErr;
        }

        $receipt = fetchFeeReceipt($pdo, 'fp.payment_id', $newPaymentId);
        $updatedSummary = getStudentSummary($pdo, $studentId);

        jsonSuccess(
            "Simulated fee payment successful! Receipt No: {$receiptNo}",
            [
                'receipt' => $receipt,
                'summary' => $updatedSummary,
            ],
            201
        );
    }

    jsonError('Method not allowed.', 405);
} catch (Throwable $e) {
    jsonError('Fee payment processing error: ' . $e->getMessage(), 500);
}
