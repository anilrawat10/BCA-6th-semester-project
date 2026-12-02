<?php

require_once '../../config/config.php';
require_once '../includes/auth.php';

require_admin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: messages.php');
    exit;
}


if (!verify_csrf_token($_POST['csrf_token'] ?? '')) {

    $_SESSION['error'] =
        'Invalid security token.';

    header('Location: messages.php');

    exit;
}


$receiver_id = filter_input(
    INPUT_POST,
    'receiver_id',
    FILTER_VALIDATE_INT
);

$subject = trim($_POST['subject'] ?? '');

$message = trim($_POST['message'] ?? '');


if (!$receiver_id) {

    $_SESSION['error'] =
        'Please select a student.';

    header('Location: messages.php');

    exit;
}


if ($subject === '' || $message === '') {

    $_SESSION['error'] =
        'Subject and message are required.';

    header('Location: messages.php');

    exit;
}


try {

    /*
     * Verify receiver is a student
     */

    $stmt = $pdo->prepare("
        SELECT id
        FROM users
        WHERE id = :id
          AND role = 'student'
        LIMIT 1
    ");

    $stmt->execute([
        'id' => $receiver_id
    ]);


    if (!$stmt->fetch()) {

        $_SESSION['error'] =
            'Invalid student account.';

        header('Location: messages.php');

        exit;
    }


    $sender_id = $_SESSION['user_id'] ?? null;


    if (!$sender_id) {

        $_SESSION['error'] =
            'Admin session not found.';

        header('Location: messages.php');

        exit;
    }


    $stmt = $pdo->prepare("
        INSERT INTO messages
        (
            sender_id,
            receiver_id,
            subject,
            message
        )
        VALUES
        (
            :sender_id,
            :receiver_id,
            :subject,
            :message
        )
    ");

    $stmt->execute([

        'sender_id' => $sender_id,

        'receiver_id' => $receiver_id,

        'subject' => $subject,

        'message' => $message

    ]);


    $_SESSION['success'] =
        'Message sent successfully.';

} catch (Throwable $e) {

    error_log(
        'Message save error: ' .
        $e->getMessage()
    );

    $_SESSION['error'] =
        'Unable to send message.';
}


header('Location: messages.php');

exit;