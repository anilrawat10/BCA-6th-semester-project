<?php

require_once '../../config/config.php';
require_once '../includes/auth.php';

require_admin();

$id = filter_input(
    INPUT_GET,
    'id',
    FILTER_VALIDATE_INT
);

if (!$id) {

    $_SESSION['error'] =
        'Invalid notice ID.';

    header('Location: notices.php');

    exit;
}


try {

    $stmt = $pdo->prepare("
        UPDATE notices
        SET status =
            CASE
                WHEN status = 'published'
                THEN 'draft'
                ELSE 'published'
            END
        WHERE id = :id
    ");

    $stmt->execute([
        'id' => $id
    ]);


    $_SESSION['success'] =
        'Notice status updated.';

} catch (Throwable $e) {

    error_log(
        'Notice toggle error: ' .
        $e->getMessage()
    );

    $_SESSION['error'] =
        'Unable to update notice.';
}


header('Location: notices.php');

exit;