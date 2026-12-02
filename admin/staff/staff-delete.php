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

    $_SESSION['error'] = 'Invalid staff ID.';

    header('Location: staff.php');

    exit;
}


try {

    $stmt = $pdo->prepare("
        UPDATE staff
        SET status = 'inactive'
        WHERE id = :id
    ");

    $stmt->execute([
        'id' => $id
    ]);


    if ($stmt->rowCount() > 0) {

        $_SESSION['success'] =
            'Staff member deactivated.';

    } else {

        $_SESSION['error'] =
            'Staff member not found.';
    }

} catch (Throwable $e) {

    error_log(
        'Staff deactivate error: ' . $e->getMessage()
    );

    $_SESSION['error'] =
        'Unable to deactivate staff.';
}


header('Location: staff.php');
exit;