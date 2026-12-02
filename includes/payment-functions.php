<?php

/*
|--------------------------------------------------------------------------
| eSewa Signature
|--------------------------------------------------------------------------
*/

function generate_esewa_signature(
    string $total_amount,
    string $transaction_uuid,
    string $product_code
): string {

    $message =
        'total_amount=' . $total_amount .
        ',transaction_uuid=' . $transaction_uuid .
        ',product_code=' . $product_code;

    return base64_encode(
        hash_hmac(
            'sha256',
            $message,
            ESEWA_SECRET_KEY,
            true
        )
    );
}


/*
|--------------------------------------------------------------------------
| Generate Payment Transaction ID
|--------------------------------------------------------------------------
*/

function generate_payment_uuid(): string
{
    return 'GK-'
        . date('YmdHis')
        . '-'
        . bin2hex(random_bytes(4));
}


/*
|--------------------------------------------------------------------------
| cURL POST JSON
|--------------------------------------------------------------------------
*/

function payment_post_json(
    string $url,
    array $payload,
    array $headers = []
): array {

    $ch = curl_init($url);

    $default_headers = [
        'Content-Type: application/json',
        'Accept: application/json'
    ];

    curl_setopt_array($ch, [

        CURLOPT_RETURNTRANSFER => true,

        CURLOPT_POST => true,

        CURLOPT_POSTFIELDS =>
            json_encode($payload),

        CURLOPT_HTTPHEADER =>
            array_merge(
                $default_headers,
                $headers
            ),

        CURLOPT_TIMEOUT => 30,

        CURLOPT_CONNECTTIMEOUT => 10,

        CURLOPT_SSL_VERIFYPEER => true,

        CURLOPT_SSL_VERIFYHOST => 2

    ]);

    $response = curl_exec($ch);

    $http_code =
        (int)curl_getinfo(
            $ch,
            CURLINFO_HTTP_CODE
        );

    $error =
        curl_error($ch);

    curl_close($ch);


    if ($response === false) {

        throw new RuntimeException(
            'Payment gateway connection failed: '
            . $error
        );
    }


    $decoded =
        json_decode(
            $response,
            true
        );


    if (!is_array($decoded)) {

        throw new RuntimeException(
            'Invalid payment gateway response.'
        );
    }


    return [
        'http_code' => $http_code,
        'data' => $decoded
    ];
}


/*
|--------------------------------------------------------------------------
| Calculate Student Outstanding
|--------------------------------------------------------------------------
*/

function student_outstanding(
    PDO $pdo,
    int $student_id
): float {

    $stmt = $pdo->prepare("
        SELECT
            COALESCE(SUM(amount), 0)
        FROM fees
        WHERE student_id = :student_id
    ");

    $stmt->execute([
        'student_id' => $student_id
    ]);

    $total_fee =
        (float)$stmt->fetchColumn();


    $stmt = $pdo->prepare("
        SELECT
            COALESCE(SUM(amount), 0)
        FROM payments
        WHERE student_id = :student_id
          AND status = 'success'
    ");

    $stmt->execute([
        'student_id' => $student_id
    ]);

    $paid =
        (float)$stmt->fetchColumn();


    return max(
        0,
        $total_fee - $paid
    );
}