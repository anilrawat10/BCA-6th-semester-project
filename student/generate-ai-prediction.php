<?php

require_once '../config/config.php';
require_once '../includes/ai-functions.php';
require_once 'includes/auth.php';

require_student();


if ($_SERVER['REQUEST_METHOD'] !== 'POST') {

    header(
        'Location: ai-recommendations.php'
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
        'Location: ai-recommendations.php'
    );

    exit;
}


$student =
    current_student();

$student_id =
    (int)$student['id'];


try {

    /*
     * Generate recommendations.
     */

    generate_student_ai_recommendations(
        $pdo,
        $student_id
    );


    /*
     * Update attendance risk.
     */

    update_attendance_alert(
        $pdo,
        $student_id
    );


    $_SESSION['success'] =
        'AI recommendations generated successfully.';


} catch (Throwable $e) {

    error_log(
        'AI recommendation error: '
        . $e->getMessage()
    );

    $_SESSION['error'] =
        'Unable to generate recommendations.';
}


header(
    'Location: ai-recommendations.php'
);

exit;