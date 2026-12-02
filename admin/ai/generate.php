<?php

require_once '../../config/config.php';
require_once '../../includes/ai-functions.php';
require_once '../includes/auth.php';

require_admin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {

    header('Location: performance.php');
    exit;
}


if (
    !verify_csrf_token(
        $_POST['csrf_token'] ?? ''
    )
) {

    $_SESSION['error'] =
        'Invalid security token.';

    header('Location: performance.php');
    exit;
}


$student_id =
    (int)($_POST['student_id'] ?? 0);


if ($student_id <= 0) {

    $_SESSION['error'] =
        'Invalid student.';

    header('Location: performance.php');
    exit;
}


try {

    predict_student_performance(
        $pdo,
        $student_id
    );

    $_SESSION['success'] =
        'AI prediction generated successfully.';

} catch (Throwable $e) {

    error_log(
        'Admin AI prediction: '
        . $e->getMessage()
    );

    $_SESSION['error'] =
        'Unable to generate AI prediction.';
}


header('Location: performance.php');
exit;