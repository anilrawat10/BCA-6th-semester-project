<?php

require_once __DIR__ . '/../config/config.php';

require_student();


$encodedData =
    $_GET['data']
    ?? $_POST['data']
    ?? '';


if ($encodedData === '') {

    $_SESSION['error'] =
        'Invalid eSewa response.';

    header('Location: pay-fee.php');
    exit;
}


/*
|--------------------------------------------------------------------------
| Decode eSewa response
|--------------------------------------------------------------------------
*/

$json =
    base64_decode(
        $encodedData,
        true
    );


if ($json === false) {

    $_SESSION['error'] =
        'Unable to decode eSewa response.';

    header('Location: pay-fee.php');
    exit;
}


$response =
    json_decode(
        $json,
        true
    );


if (!is_array($response)) {

    $_SESSION['error'] =
        'Invalid eSewa response format.';

    header('Location: pay-fee.php');
    exit;
}


$transactionUuid =
    $response['transaction_uuid']
    ?? '';

$totalAmount =
    $response['total_amount']
    ?? '';

$productCode =
    $response['product_code']
    ?? '';

$status =
    $response['status']
    ?? '';

$receivedSignature =
    $response['signature']
    ?? '';


if (
    $transactionUuid === ''
    ||
    $totalAmount === ''
    ||
    $productCode === ''
    ||
    $receivedSignature === ''
) {

    $_SESSION['error'] =
        'Incomplete eSewa response.';

    header('Location: pay-fee.php');
    exit;
}


/*
|--------------------------------------------------------------------------
| Verify response signature
|--------------------------------------------------------------------------
*/

$signedFieldNames =
    $response['signed_field_names']
    ?? '';


$fields =
    explode(
        ',',
        $signedFieldNames
    );


$signatureMessage = [];


foreach ($fields as $field) {

    if (!array_key_exists(
        $field,
        $response
    )) {

        $_SESSION['error'] =
            'Invalid signed response.';

        header('Location: pay-fee.php');
        exit;
    }

    $signatureMessage[] =
        $field . '=' .
        $response[$field];
}


$signatureMessage =
    implode(
        ',',
        $signatureMessage
    );


$expectedSignature =
    base64_encode(
        hash_hmac(
            'sha256',
            $signatureMessage,
            ESEWA_SECRET_KEY,
            true
        )
    );


if (!hash_equals(
    $expectedSignature,
    $receivedSignature
)) {

    $_SESSION['error'] =
        'eSewa response signature verification failed.';

    header('Location: pay-fee.php');
    exit;
}


/*
|--------------------------------------------------------------------------
| Verify expected product
|--------------------------------------------------------------------------
*/

if (
    $productCode !==
    ESEWA_PRODUCT_CODE
) {

    $_SESSION['error'] =
        'Invalid eSewa product code.';

    header('Location: pay-fee.php');
    exit;
}


/*
|--------------------------------------------------------------------------
| Find pending payment
|--------------------------------------------------------------------------
*/

$stmt = $pdo->prepare("
    SELECT *

    FROM payments

    WHERE gateway = 'esewa'

    AND gateway_transaction_id =
        :transaction_uuid

    LIMIT 1
");

$stmt->execute([
    ':transaction_uuid' =>
        $transactionUuid
]);

$payment =
    $stmt->fetch();


if (!$payment) {

    $_SESSION['error'] =
        'Payment record not found.';

    header('Location: pay-fee.php');
    exit;
}


/*
|--------------------------------------------------------------------------
| Verify amount
|--------------------------------------------------------------------------
*/

if (
    abs(
        (float) $payment['amount']
        -
        (float) $totalAmount
    ) > 0.001
) {

    $_SESSION['error'] =
        'Payment amount verification failed.';

    header('Location: pay-fee.php');
    exit;
}


/*
|--------------------------------------------------------------------------
| At this point signature and amount match.
|
| For production, also perform the current eSewa
| transaction status verification API before finalizing.
|--------------------------------------------------------------------------
*/

if ($status === 'COMPLETE') {

    $stmt = $pdo->prepare("
        UPDATE payments

        SET
            status = 'success',
            transaction_id = :transaction_id,
            gateway_reference = :gateway_reference,
            payment_date = CURDATE(),
            remarks = 'eSewa payment verified'

        WHERE id = :id

        AND status = 'pending'
    ");

    $stmt->execute([

        ':transaction_id' =>
            $response[
                'transaction_code'
            ]
            ?? $transactionUuid,

        ':gateway_reference' =>
            $transactionUuid,

        ':id' =>
            $payment['id']
    ]);


    $_SESSION['success'] =
        'eSewa payment completed successfully.';

} else {

    $stmt = $pdo->prepare("
        UPDATE payments

        SET
            status = 'failed',
            remarks = :remarks

        WHERE id = :id
    ");

    $stmt->execute([

        ':remarks' =>
            'eSewa status: ' . $status,

        ':id' =>
            $payment['id']
    ]);


    $_SESSION['error'] =
        'eSewa payment was not completed.';
}


header('Location: pay-fee.php');
exit;