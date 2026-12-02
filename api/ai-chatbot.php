<?php

require_once '../config/config.php';
require_once '../includes/ai-functions.php';
require_once '../student/includes/auth.php';

header(
    'Content-Type: application/json'
);


if (
    $_SERVER['REQUEST_METHOD']
    !== 'POST'
) {

    http_response_code(405);

    echo json_encode([
        'success' => false,
        'message' => 'Method not allowed.'
    ]);

    exit;
}


require_student();


$student =
    current_student();

$student_id =
    (int)$student['id'];


$data =
    json_decode(
        file_get_contents('php://input'),
        true
    );


$message =
    trim(
        $data['message'] ?? ''
    );


if ($message === '') {

    http_response_code(400);

    echo json_encode([
        'success' => false,
        'message' =>
            'Message is required.'
    ]);

    exit;
}


try {

    $response =
        ask_student_chatbot(
            $pdo,
            $student_id,
            $message
        );


    echo json_encode([

        'success' => true,

        'data' => [

            'response' =>
                $response

        ]

    ]);


} catch (Throwable $e) {

    error_log(
        'AI chatbot API: '
        . $e->getMessage()
    );


    http_response_code(500);

    echo json_encode([

        'success' => false,

        'message' =>
            'Unable to process request.'

    ]);
}