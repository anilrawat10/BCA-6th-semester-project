<?php

require_once '../../config/config.php';
require_once '../../includes/payment-functions.php';
require_once '../includes/auth.php';

require_student();


$pidx =
    $_GET['pidx'] ?? '';


$status =
    $_GET['status'] ?? '';


if ($pidx === '') {

    $_SESSION['error'] =
        'Khalti payment reference was not received.';

    header(
        'Location: ../payment-history.php'
    );

    exit;
}


/*
|--------------------------------------------------------------------------
| Only verify a payment belonging to
| the currently authenticated student.
|--------------------------------------------------------------------------
*/

$student =
    current_student();

$student_id =
    (int)$student['id'];


$stmt = $pdo->prepare("
    SELECT *
    FROM payments
    WHERE student_id = :student_id
      AND transaction_id = :transaction_id
    LIMIT 1
");

$stmt->execute([

    'student_id' =>
        $student_id,

    'transaction_id' =>
        $pidx

]);

$payment =
    $stmt->fetch();


if (!$payment) {

    $_SESSION['error'] =
        'Payment record not found.';

    header(
        'Location: ../payment-history.php'
    );

    exit;
}


/*
|--------------------------------------------------------------------------
| Always perform server-side lookup
|--------------------------------------------------------------------------
*/

$result =
    payment_post_json(
        KHALTI_LOOKUP_URL,
        [
            'pidx' => $pidx
        ],
        [
            'Authorization: Key '
            . KHALTI_SECRET_KEY
        ]
    );


$data =
    $result['data'];


$gateway_amount_paisa =
    (int)(
        $data['total_amount']
        ?? 0
    );


$expected_paisa =
    (int)round(
        ((float)$payment['amount']) * 100
    );


$gateway_status =
    $data['status'] ?? '';


/*
|--------------------------------------------------------------------------
| Validate Amount
|--------------------------------------------------------------------------
*/

if (
    $gateway_amount_paisa
    !==
    $expected_paisa
) {

    $_SESSION['error'] =
        'Khalti payment amount verification failed.';

    header(
        'Location: ../payment-history.php'
    );

    exit;
}


/*
|--------------------------------------------------------------------------
| Validate Status
|--------------------------------------------------------------------------
*/

if (
    strtolower($gateway_status)
    !== 'completed'
) {

    $_SESSION['error'] =
        'Khalti payment was not completed.';

    header(
        'Location: ../payment-history.php'
    );

    exit;
}


/*
|--------------------------------------------------------------------------
| Mark Successful
|--------------------------------------------------------------------------
*/

$pdo->beginTransaction();

try {

    $stmt = $pdo->prepare("
        SELECT status
        FROM payments
        WHERE id = :id
        FOR UPDATE
    ");

    $stmt->execute([
        'id' => $payment['id']
    ]);

    $current_status =
        $stmt->fetchColumn();


    if ($current_status !== 'success') {

        $transaction_id =
            $data['transaction_id']
            ?? $pidx;


        $stmt = $pdo->prepare("
            UPDATE payments

            SET
                status = 'success',
                transaction_id = :transaction_id,
                remarks =
                    'Khalti payment verified successfully'

            WHERE id = :id
        ");

        $stmt->execute([

            'transaction_id' =>
                $transaction_id,

            'id' =>
                $payment['id']

        ]);
    }


    $pdo->commit();


    $_SESSION['success'] =
        'Khalti payment verified successfully.';


    header(
        'Location: ../payment-history.php'
    );

    exit;

} catch (Throwable $e) {

    $pdo->rollBack();

    error_log(
        'Khalti payment update error: '
        . $e->getMessage()
    );

    exit(
        'Unable to update payment.'
    );
}