<?php

require_once __DIR__ . '/../config/config.php';

require_student();


$pidx =
    trim($_GET['pidx'] ?? '');

$status =
    trim($_GET['status'] ?? '');

$callbackAmount =
    (int) ($_GET['amount'] ?? 0);

$purchaseOrderId =
    trim(
        $_GET['purchase_order_id']
        ?? ''
    );


if ($pidx === '') {

    $_SESSION['error'] =
        'Invalid Khalti callback.';

    header('Location: pay-fee.php');
    exit;
}


/*
|--------------------------------------------------------------------------
| Find our pending payment
|--------------------------------------------------------------------------
*/

$stmt = $pdo->prepare("
    SELECT *

    FROM payments

    WHERE gateway = 'khalti'

    AND gateway_transaction_id =
        :pidx

    LIMIT 1
");

$stmt->execute([
    ':pidx' => $pidx
]);

$payment =
    $stmt->fetch();


if (!$payment) {

    $_SESSION['error'] =
        'Khalti payment record not found.';

    header('Location: pay-fee.php');
    exit;
}


/*
|--------------------------------------------------------------------------
| Convert our DB amount to paisa
|--------------------------------------------------------------------------
*/

$expectedAmount =
    (int) round(
        (float) $payment['amount']
        * 100
    );


/*
|--------------------------------------------------------------------------
| Check callback amount
|--------------------------------------------------------------------------
*/

if (
    $callbackAmount > 0
    &&
    $callbackAmount !== $expectedAmount
) {

    $_SESSION['error'] =
        'Khalti payment amount verification failed.';

    header('Location: pay-fee.php');
    exit;
}


/*
|--------------------------------------------------------------------------
| Optional purchase order validation
|--------------------------------------------------------------------------
*/

if (
    $purchaseOrderId !== ''
    &&
    $payment['gateway_reference'] !==
    $purchaseOrderId
) {

    $_SESSION['error'] =
        'Khalti purchase order verification failed.';

    header('Location: pay-fee.php');
    exit;
}


/*
|--------------------------------------------------------------------------
| FINAL VERIFICATION USING KHALTI LOOKUP
|--------------------------------------------------------------------------
*/

$ch =
    curl_init(
        KHALTI_API_URL .
        'epayment/lookup/'
    );


curl_setopt_array(
    $ch,
    [

        CURLOPT_RETURNTRANSFER =>
            true,

        CURLOPT_POST =>
            true,

        CURLOPT_POSTFIELDS =>
            json_encode([
                'pidx' => $pidx
            ]),

        CURLOPT_HTTPHEADER => [

            'Authorization: Key ' .
            KHALTI_SECRET_KEY,

            'Content-Type: application/json',

            'Accept: application/json'

        ],

        CURLOPT_TIMEOUT =>
            20

    ]
);


$response =
    curl_exec($ch);


$httpCode =
    curl_getinfo(
        $ch,
        CURLINFO_HTTP_CODE
    );


$curlError =
    curl_error($ch);


curl_close($ch);


if (
    $response === false
    ||
    $curlError !== ''
) {

    error_log(
        'Khalti lookup CURL error: ' .
        $curlError
    );

    $_SESSION['error'] =
        'Unable to verify Khalti payment.';

    header('Location: pay-fee.php');
    exit;
}


$lookup =
    json_decode(
        $response,
        true
    );


if (
    $httpCode < 200
    ||
    $httpCode >= 300
    ||
    !is_array($lookup)
) {

    error_log(
        'Khalti lookup response: ' .
        $response
    );

    $_SESSION['error'] =
        'Khalti payment verification failed.';

    header('Location: pay-fee.php');
    exit;
}


/*
|--------------------------------------------------------------------------
| Check pidx
|--------------------------------------------------------------------------
*/

if (
    ($lookup['pidx'] ?? '')
    !==
    $pidx
) {

    $_SESSION['error'] =
        'Invalid Khalti payment identifier.';

    header('Location: pay-fee.php');
    exit;
}


/*
|--------------------------------------------------------------------------
| Check amount returned by Khalti
|--------------------------------------------------------------------------
*/

$verifiedAmount =
    (int) (
        $lookup['total_amount']
        ?? 0
    );


if (
    $verifiedAmount
    !==
    $expectedAmount
) {

    $_SESSION['error'] =
        'Verified Khalti amount does not match the fee amount.';

    header('Location: pay-fee.php');
    exit;
}


/*
|--------------------------------------------------------------------------
| Only Completed is success
|--------------------------------------------------------------------------
*/

$verifiedStatus =
    $lookup['status']
    ?? '';


if ($verifiedStatus === 'Completed') {

    $transactionId =
        $lookup['transaction_id']
        ?? $pidx;


    $stmt = $pdo->prepare("
        UPDATE payments

        SET
            status = 'success',
            transaction_id = :transaction_id,
            gateway_reference = :gateway_reference,
            payment_date = CURDATE(),
            remarks = 'Khalti payment verified'

        WHERE id = :id

        AND status = 'pending'
    ");

    $stmt->execute([

        ':transaction_id' =>
            $transactionId,

        ':gateway_reference' =>
            $pidx,

        ':id' =>
            $payment['id']

    ]);


    $_SESSION['success'] =
        'Khalti payment completed successfully.';

} else {


    $newStatus =
        match ($verifiedStatus) {

            'Pending' =>
                'pending',

            'Refunded',
            'Partially Refunded' =>
                'failed',

            'Expired',
            'User canceled' =>
                'failed',

            default =>
                'failed'

        };


    $stmt = $pdo->prepare("
        UPDATE payments

        SET
            status = :status,
            remarks = :remarks

        WHERE id = :id

        AND status = 'pending'
    ");

    $stmt->execute([

        ':status' =>
            $newStatus,

        ':remarks' =>
            'Khalti status: ' .
            $verifiedStatus,

        ':id' =>
            $payment['id']

    ]);


    $_SESSION['error'] =
        'Khalti payment status: ' .
        $verifiedStatus;
}


header('Location: pay-fee.php');
exit;