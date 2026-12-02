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


if (
    empty(KHALTI_SECRET_KEY)
) {
    exit(
        'Khalti secret key is not configured.'
    );
}


$student =
    current_student();


if (!$student) {
    exit('Student profile not found.');
}


$student_id =
    (int)$student['id'];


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
| Khalti uses paisa
|--------------------------------------------------------------------------
*/

$amount_paisa =
    (int)round(
        $requested_amount * 100
    );


$purchase_order_id =
    generate_payment_uuid();


/*
|--------------------------------------------------------------------------
| Initiate Khalti
|--------------------------------------------------------------------------
*/

$payload = [

    'return_url' =>
        APP_URL
        . '/student/payment/khalti-return.php',

    'website_url' =>
        APP_URL,

    'amount' =>
        $amount_paisa,

    'purchase_order_id' =>
        $purchase_order_id,

    'purchase_order_name' =>
        'Gyan Kendra Fee Payment',

    'customer_info' => [

        'name' =>
            $student['name'],

        'email' =>
            $student['email'] ?? '',

        'phone' =>
            $student['phone'] ?? ''

    ]

];


$result =
    payment_post_json(
        KHALTI_INITIATE_URL,
        $payload,
        [
            'Authorization: Key '
            . KHALTI_SECRET_KEY
        ]
    );


$data =
    $result['data'];


if (
    empty($data['pidx'])
    ||
    empty($data['payment_url'])
) {

    error_log(
        'Khalti initiation response: '
        . json_encode($data)
    );

    exit(
        'Unable to initiate Khalti payment.'
    );
}


/*
|--------------------------------------------------------------------------
| Save Pending Payment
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
        'khalti',
        :transaction_id,
        NOW(),
        'pending',
        :remarks
    )
");

$stmt->execute([

    'student_id' =>
        $student_id,

    'amount' =>
        $requested_amount,

    'transaction_id' =>
        $data['pidx'],

    'remarks' =>
        'Khalti pidx: '
        . $data['pidx']
]);


/*
|--------------------------------------------------------------------------
| Redirect
|--------------------------------------------------------------------------
*/

header(
    'Location: '
    . $data['payment_url']
);

exit;