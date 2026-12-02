<?php

require_once '../config/config.php';


function call_ai_service(
    string $endpoint,
    array $payload
): array {

    $url =
        rtrim(
            AI_SERVICE_URL,
            '/'
        )
        . '/'
        . ltrim(
            $endpoint,
            '/'
        );


    $ch =
        curl_init($url);


    curl_setopt_array($ch, [

        CURLOPT_RETURNTRANSFER => true,

        CURLOPT_POST => true,

        CURLOPT_POSTFIELDS =>
            json_encode($payload),

        CURLOPT_HTTPHEADER => [

            'Content-Type: application/json',

            'Accept: application/json',

            'X-AI-API-Key: '
            . AI_SERVICE_API_KEY

        ],

        CURLOPT_TIMEOUT =>
            AI_SERVICE_TIMEOUT,

        CURLOPT_CONNECTTIMEOUT => 5,

        CURLOPT_SSL_VERIFYPEER => true,

        CURLOPT_SSL_VERIFYHOST => 2

    ]);


    $response =
        curl_exec($ch);


    $http_code =
        curl_getinfo(
            $ch,
            CURLINFO_HTTP_CODE
        );


    $error =
        curl_error($ch);


    curl_close($ch);


    if ($response === false) {

        error_log(
            'AI service connection error: '
            . $error
        );

        return [

            'success' => false,

            'message' =>
                'AI service unavailable.'

        ];
    }


    $data =
        json_decode(
            $response,
            true
        );


    if (!is_array($data)) {

        return [

            'success' => false,

            'message' =>
                'Invalid AI service response.'

        ];
    }


    if (
        $http_code < 200
        ||
        $http_code >= 300
    ) {

        return [

            'success' => false,

            'message' =>
                $data['message']
                ?? 'AI service request failed.'

        ];
    }


    return $data;
}