<?php

require_once '../../config/config.php';
require_once '../../includes/payment-functions.php';
require_once '../includes/auth.php';

require_student();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../fees.php');
    exit;
}


if (
    !verify_csrf_token(
        $_POST['csrf_token'] ?? ''
    )
) {
    exit('Invalid security token.');
}


$student = current_student();

if (!$student) {
    exit('Student profile not found.');
}


$student_id =
    (int)$student['id'];


/*
|--------------------------------------------------------------------------
| Server-side Amount Validation
|--------------------------------------------------------------------------
*/

$requested_amount =
    (float)($_POST['amount'] ?? 0);


$pending =
    student_outstanding(
        $pdo,
        $student_id
    );


if ($requested_amount <= 0) {
    exit('Invalid payment amount.');
}


if ($requested_amount > $pending) {
    exit('Payment amount exceeds outstanding balance.');
}


/*
|--------------------------------------------------------------------------
| Generate Transaction UUID
|--------------------------------------------------------------------------
*/

$transaction_uuid =
    generate_payment_uuid();


$total_amount =
    number_format(
        $requested_amount,
        2,
        '.',
        ''
    );


$signature =
    generate_esewa_signature(
        $total_amount,
        $transaction_uuid,
        ESEWA_MERCHANT_CODE
    );


/*
|--------------------------------------------------------------------------
| Create Pending Payment Record
|--------------------------------------------------------------------------
*/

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
        'esewa',
        :transaction_id,
        NOW(),
        'pending',
        'eSewa online payment initiated'
    )
");

$stmt->execute([

    'student_id' =>
        $student_id,

    'amount' =>
        $requested_amount,

    'transaction_id' =>
        $transaction_uuid

]);


/*
|--------------------------------------------------------------------------
| Redirect to eSewa
|--------------------------------------------------------------------------
*/

?>

<!DOCTYPE html>

<html>

<head>

    <meta charset="UTF-8">

    <title>
        Redirecting to eSewa
    </title>

</head>

<body>

    <p>
        Redirecting to eSewa...
    </p>


    <form
        id="esewaForm"
        action="<?= htmlspecialchars(
            ESEWA_PAYMENT_URL
        ); ?>"
        method="POST"
    >

        <input
            type="hidden"
            name="amount"
            value="<?= htmlspecialchars(
                $total_amount
            ); ?>"
        >

        <input
            type="hidden"
            name="tax_amount"
            value="0"
        >

        <input
            type="hidden"
            name="total_amount"
            value="<?= htmlspecialchars(
                $total_amount
            ); ?>"
        >

        <input
            type="hidden"
            name="transaction_uuid"
            value="<?= htmlspecialchars(
                $transaction_uuid
            ); ?>"
        >

        <input
            type="hidden"
            name="product_code"
            value="<?= htmlspecialchars(
                ESEWA_MERCHANT_CODE
            ); ?>"
        >

        <input
            type="hidden"
            name="product_service_charge"
            value="0"
        >

        <input
            type="hidden"
            name="product_delivery_charge"
            value="0"
        >

        <input
            type="hidden"
            name="success_url"
            value="<?= htmlspecialchars(
                APP_URL
                . '/student/payment/esewa-success.php'
            ); ?>"
        >

        <input
            type="hidden"
            name="failure_url"
            value="<?= htmlspecialchars(
                APP_URL
                . '/student/payment/esewa-failure.php'
            ); ?>"
        >

        <input
            type="hidden"
            name="signed_field_names"
            value="total_amount,transaction_uuid,product_code"
        >

        <input
            type="hidden"
            name="signature"
            value="<?= htmlspecialchars(
                $signature
            ); ?>"
        >

    </form>


    <script>

        document
            .getElementById('esewaForm')
            .submit();

    </script>

</body>

</html>