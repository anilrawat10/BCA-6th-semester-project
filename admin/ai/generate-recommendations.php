<?php

require_once '../../config/config.php';
require_once '../../includes/ai-functions.php';
require_once '../includes/auth.php';

require_admin();


if ($_SERVER['REQUEST_METHOD'] !== 'POST') {

    header(
        'Location: recommendations.php'
    );

    exit;
}


if (
    !verify_csrf_token(
        $_POST['csrf_token'] ?? ''
    )
) {

    $_SESSION['error'] =
        'Invalid security token.';

    header(
        'Location: recommendations.php'
    );

    exit;
}


$student_id =
    (int)($_POST['student_id'] ?? 0);


if ($student_id <= 0) {

    $_SESSION['error'] =
        'Invalid student.';

    header(
        'Location: recommendations.php'
    );

    exit;
}


try {

    generate_student_ai_recommendations(
        $pdo,
        $student_id
    );


    update_attendance_alert(
        $pdo,
        $student_id
    );


    $_SESSION['success'] =
        'AI recommendations generated.';


} catch (Throwable $e) {

    error_log(
        'Admin AI recommendations: '
        . $e->getMessage()
    );

    $_SESSION['error'] =
        'Unable to generate recommendations.';
}


header(
    'Location: recommendations.php'
);

exit;