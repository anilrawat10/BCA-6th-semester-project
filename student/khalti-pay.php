<?php

require_once __DIR__ . '/../config/config.php';

require_student();


if ($_SERVER['REQUEST_METHOD'] !== 'POST') {

    header('Location: pay-fee.php');
    exit;
}


if (!verify_csrf_token(
    $_POST['csrf_token'] ?? ''
)) {

    $_SESSION['error'] =
        'Invalid security token.';

    header('Location: pay-fee.php');
    exit;
}


$studentId =
    (int) ($_SESSION['student_id'] ?? 0);

$amountNpr =
    (float) ($_POST['amount'] ?? 0);


/*
|--------------------------------------------------------------------------
| Recalculate balance from database
|--------------------------------------------------------------------------
*/

$stmt = $pdo->prepare("
    SELECT
        COALESCE(
            (
                SELECT SUM(f.amount)
                FROM fees f
                WHERE f.student_id = s.id
            ),
            0
        )
        -
        COALESCE(
            (
                SELECT SUM(p.amount)
                FROM payments p
                WHERE p.student_id = s.id
                AND p.status = 'success'
            ),
            0
        )

    FROM students s

    WHERE s.id = :student_id

    LIMIT 1
");

$stmt->execute([
    ':student_id' =>
        $studentId
]);

$outstanding =
    max(
        0,
        (float) $stmt->fetchColumn()
);


if (
    $amountNpr <= 0
    ||
    $amountNpr > $outstanding
) {

    $_SESSION['error'] =
        'Invalid payment amount.';

    header('Location: pay-fee.php');
    exit;
}


/*
|--------------------------------------------------------------------------
| Convert NPR → paisa
|--------------------------------------------------------------------------
*/

$amountPaisa =
    (int) round(
        $amountNpr * 100
    );


$purchaseOrderId =
    'GK-' .
    date('YmdHis') .
    '-' .
    bin2hex(
        random_bytes(4)
    );


/*
|--------------------------------------------------------------------------
| Student information
|--------------------------------------------------------------------------
*/

$stmt = $pdo->prepare("
    SELECT
        name,
        email,
        phone

    FROM students

    WHERE id = :id

    LIMIT 1
");

$stmt->execute([
    ':id' => $studentId
]);

$student =
    $stmt->fetch();


/*
|--------------------------------------------------------------------------
| Khalti request
|--------------------------------------------------------------------------
*/

$payload = [

    'return_url' =>
        KHALTI_CALLBACK_URL,

    'website_url' =>
        APP_URL,

    'amount' =>
        $amountPaisa,

    'purchase_order_id' =>
        $purchaseOrderId,

    'purchase_order_name' =>
        'Gyan Kendra Student Fee',

    'customer_info' => [

        'name' =>
            $student['name'] ?? '',

        'email' =>
            $student['email'] ?? '',

        'phone' =>
            $student['phone'] ?? ''

    ]

];


$ch =
    curl_init(
        KHALTI_API_URL .
        'epayment/initiate/'
    );


curl_setopt_array(
    $ch,
    [

        CURLOPT_RETURNTRANSFER =>
            true,

        CURLOPT_POST =>
            true,

        CURLOPT_POSTFIELDS =>
            json_encode(
                $payload
            ),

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
        'Khalti CURL error: ' .
        $curlError
    );

    $_SESSION['error'] =
        'Unable to connect to Khalti.';

    header('Location: pay-fee.php');
    exit;
}


$data =
    json_decode(
        $response,
        true
    );


if (
    $httpCode < 200
    ||
    $httpCode >= 300
    ||
    empty($data['pidx'])
    ||
    empty($data['payment_url'])
) {

    error_log(
        'Khalti initiation response: ' .
        $response
    );

    $_SESSION['error'] =
        'Khalti payment could not be initiated.';

    header('Location: pay-fee.php');
    exit;
}


/*
|--------------------------------------------------------------------------
| Store pending payment
|--------------------------------------------------------------------------
*/

$stmt = $pdo->prepare("
    INSERT INTO payments
    (
        student_id,
        amount,
        payment_method,
        gateway,
        gateway_transaction_id,
        gateway_reference,
        payment_date,
        status,
        remarks
    )

    VALUES
    (
        :student_id,
        :amount,
        'khalti',
        'khalti',
        :pidx,
        :purchase_order_id,
        CURDATE(),
        'pending',
        'Khalti online payment initiated'
    )
");

$stmt->execute([

    ':student_id' =>
        $studentId,

    ':amount' =>
        $amountNpr,

    ':pidx' =>
        $data['pidx'],

    ':purchase_order_id' =>
        $purchaseOrderId

]);


/*
|--------------------------------------------------------------------------
| Redirect customer
|--------------------------------------------------------------------------
*/

header(
    'Location: ' .
    $data['payment_url']
);

exit;