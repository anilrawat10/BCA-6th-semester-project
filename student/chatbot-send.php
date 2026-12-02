<?php

require_once '../config/config.php';
require_once '../includes/ai-functions.php';
require_once 'includes/auth.php';

require_student();


if (
    $_SERVER['REQUEST_METHOD']
    !== 'POST'
) {

    header(
        'Location: chatbot.php'
    );

    exit;
}


/*
 * CSRF protection.
 */

if (
    !verify_csrf_token(
        $_POST['csrf_token'] ?? ''
    )
) {

    $_SESSION['error'] =
        'Invalid security token.';

    header(
        'Location: chatbot.php'
    );

    exit;
}


$message =
    trim(
        $_POST['message'] ?? ''
    );


if ($message === '') {

    $_SESSION['error'] =
        'Please enter a message.';

    header(
        'Location: chatbot.php'
    );

    exit;
}


if (mb_strlen($message) > 1000) {

    $_SESSION['error'] =
        'Message is too long.';

    header(
        'Location: chatbot.php'
    );

    exit;
}


$student =
    current_student();

$student_id =
    (int)$student['id'];


try {

    ask_student_chatbot(
        $pdo,
        $student_id,
        $message
    );


} catch (
    InvalidArgumentException $e
) {

    $_SESSION['error'] =
        $e->getMessage();


} catch (Throwable $e) {

    error_log(
        'Chatbot error: '
        . $e->getMessage()
    );

    $_SESSION['error'] =
        'The AI assistant is temporarily unavailable.';
}


header(
    'Location: chatbot.php'
);

exit;