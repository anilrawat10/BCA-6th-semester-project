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
        DELETE FROM notices
        WHERE id = :id
    ");

    $stmt->execute([
        'id' => $id
    ]);


    $_SESSION['success'] =
        'Notice deleted successfully.';

} catch (Throwable $e) {

    error_log(
        'Notice delete error: ' .
        $e->getMessage()
    );

    $_SESSION['error'] =
        'Unable to delete notice.';
}


header('Location: notices.php');

exit;