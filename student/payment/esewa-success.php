<?php

require_once '../../config/config.php';
require_once '../../includes/payment-functions.php';
require_once '../includes/auth.php';

require_student();


$encoded =
    $_GET['data'] ?? '';


if ($encoded === '') {
    exit('Invalid eSewa response.');
}


$decoded =
    base64_decode(
        $encoded,
        true
    );


if ($decoded === false) {
    exit('Unable to decode eSewa response.');
}


$response =
    json_decode(
        $decoded,
        true
    );


if (
    !is_array($response)
) {
    exit('Invalid eSewa response.');
}


$transaction_uuid =
    $response['transaction_uuid']
    ?? '';


$status =
    $response['status']
    ?? '';


if (
    $transaction_uuid === ''
) {
    exit('Transaction ID missing.');
}


if (
    $status !== 'COMPLETE'
) {
    exit('eSewa transaction is not complete.');
}


/*
|--------------------------------------------------------------------------
| Find Own Pending Payment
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
        $transaction_uuid

]);

$payment =
    $stmt->fetch();


if (!$payment) {
    exit('Payment record not found.');
}


/*
|--------------------------------------------------------------------------
| Verify Amount
|--------------------------------------------------------------------------
*/

$gateway_amount =
    (float)(
        $response['total_amount']
        ?? 0
    );


if (
    abs(
        $gateway_amount
        - (float)$payment['amount']
    ) > 0.01
) {

    exit(
        'Payment amount verification failed.'
    );
}


/*
|--------------------------------------------------------------------------
| Verify eSewa Status
|--------------------------------------------------------------------------
*/

$verify_url =
    ESEWA_STATUS_URL
    . '?product_code='
    . urlencode(ESEWA_MERCHANT_CODE)
    . '&total_amount='
    . urlencode(
        number_format(
            (float)$payment['amount'],
            2,
            '.',
            ''
        )
    )
    . '&transaction_uuid='
    . urlencode(
        $transaction_uuid
    );


$ch =
    curl_init($verify_url);

curl_setopt_array($ch, [

    CURLOPT_RETURNTRANSFER => true,

    CURLOPT_TIMEOUT => 20,

    CURLOPT_SSL_VERIFYPEER => true,

    CURLOPT_SSL_VERIFYHOST => 2

]);

$verification_response =
    curl_exec($ch);

$http_code =
    curl_getinfo(
        $ch,
        CURLINFO_HTTP_CODE
    );

curl_close($ch);


if (
    $verification_response === false
    || $http_code < 200
    || $http_code >= 300
) {

    exit(
        'Unable to verify payment with eSewa.'
    );
}


$verification =
    json_decode(
        $verification_response,
        true
    );


if (
    !is_array($verification)
) {
    exit('Invalid eSewa verification response.');
}


if (
    ($verification['status'] ?? '')
    !== 'COMPLETE'
) {

    exit(
        'eSewa has not confirmed this payment.'
    );
}


/*
|--------------------------------------------------------------------------
| Final Database Update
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


    /*
     * Idempotency:
     * Don't record the same payment twice.
     */

    if ($current_status !== 'success') {

        $stmt = $pdo->prepare("
            UPDATE payments
            SET
                status = 'success',
                remarks = 'eSewa payment verified successfully'
            WHERE id = :id
        ");

        $stmt->execute([
            'id' => $payment['id']
        ]);
    }


    $pdo->commit();


    $_SESSION['success'] =
        'eSewa payment verified successfully.';


    header(
        'Location: ../payment-history.php'
    );

    exit;

} catch (Throwable $e) {

    $pdo->rollBack();

    error_log(
        'eSewa payment update error: '
        . $e->getMessage()
    );

    exit(
        'Unable to update payment.'
    );
}