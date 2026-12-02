<?php

require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/../config/config.php';

require_admin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {

    header('Location: fees.php');
    exit;
}


if (!verify_csrf_token($_POST['csrf_token'] ?? '')) {

    $_SESSION['error'] =
        'Invalid security token.';

    header('Location: fees.php');
    exit;
}


$student_id =
    (int) ($_POST['student_id'] ?? 0);

$amount =
    (float) ($_POST['amount'] ?? 0);

$payment_method =
    trim($_POST['payment_method'] ?? 'cash');

$payment_date =
    trim($_POST['payment_date'] ?? '');

$transaction_id =
    trim($_POST['transaction_id'] ?? '');

$remarks =
    trim($_POST['remarks'] ?? '');


$allowedMethods = [
    'cash',
    'bank',
    'other'
];


if ($student_id <= 0) {

    $_SESSION['error'] =
        'Invalid student.';

    header('Location: fees.php');
    exit;
}


if ($amount <= 0) {

    $_SESSION['error'] =
        'Payment amount must be greater than zero.';

    header(
        'Location: payment-add.php?student_id=' .
        $student_id
    );

    exit;
}


if (!in_array(
    $payment_method,
    $allowedMethods,
    true
)) {

    $_SESSION['error'] =
        'Invalid payment method.';

    header(
        'Location: payment-add.php?student_id=' .
        $student_id
    );

    exit;
}


if ($payment_date === '') {

    $payment_date =
        date('Y-m-d');
}


try {

    $pdo->beginTransaction();


    // Lock student row during collection

    $stmt = $pdo->prepare("
        SELECT id
        FROM students
        WHERE id = :id
        LIMIT 1
        FOR UPDATE
    ");

    $stmt->execute([
        ':id' => $student_id
    ]);

    if (!$stmt->fetch()) {

        throw new RuntimeException(
            'Student does not exist.'
        );
    }


    // Calculate total fee

    $stmt = $pdo->prepare("
        SELECT
            COALESCE(SUM(amount), 0)

        FROM fees

        WHERE student_id = :student_id
    ");

    $stmt->execute([
        ':student_id' => $student_id
    ]);

    $totalFee =
        (float) $stmt->fetchColumn();


    // Calculate successful payments

    $stmt = $pdo->prepare("
        SELECT
            COALESCE(SUM(amount), 0)

        FROM payments

        WHERE student_id = :student_id
        AND status = 'success'
    ");

    $stmt->execute([
        ':student_id' => $student_id
    ]);

    $totalPaid =
        (float) $stmt->fetchColumn();


    $outstanding =
        max(
            0,
            $totalFee - $totalPaid
        );


    // Never trust the amount supplied by browser

    if ($amount > $outstanding) {

        throw new RuntimeException(
            'Payment cannot be greater than the outstanding balance.'
        );
    }


    // Prevent duplicate manual transaction reference

    if ($transaction_id !== '') {

        $stmt = $pdo->prepare("
            SELECT COUNT(*)
            FROM payments
            WHERE transaction_id = :transaction_id
        ");

        $stmt->execute([
            ':transaction_id' =>
                $transaction_id
        ]);

        if ((int) $stmt->fetchColumn() > 0) {

            throw new RuntimeException(
                'This transaction/reference number has already been used.'
            );
        }
    }


    // Create payment

    $stmt = $pdo->prepare("
        INSERT INTO payments
        (
            student_id,
            amount,
            payment_method,
            transaction_id,
            payment_date,
            status,
            remarks
        )

        VALUES
        (
            :student_id,
            :amount,
            :payment_method,
            :transaction_id,
            :payment_date,
            'success',
            :remarks
        )
    ");


    $stmt->execute([

        ':student_id' =>
            $student_id,

        ':amount' =>
            $amount,

        ':payment_method' =>
            $payment_method,

        ':transaction_id' =>
            $transaction_id !== ''
                ? $transaction_id
                : null,

        ':payment_date' =>
            $payment_date,

        ':remarks' =>
            $remarks !== ''
                ? $remarks
                : null
    ]);


    $paymentId =
        (int) $pdo->lastInsertId();


    // New balance

    $newPaid =
        $totalPaid + $amount;

    $newBalance =
        max(
            0,
            $totalFee - $newPaid
        );


    $pdo->commit();


    $_SESSION['success'] =
        'Payment recorded successfully.';


    header(
        'Location: payment-receipt.php?id=' .
        $paymentId
    );

    exit;


} catch (Throwable $e) {

    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }


    error_log(
        'Payment collection error: ' .
        $e->getMessage()
    );


    $_SESSION['error'] =
        $e->getMessage();


    header(
        'Location: payment-add.php?student_id=' .
        $student_id
    );

    exit;
}