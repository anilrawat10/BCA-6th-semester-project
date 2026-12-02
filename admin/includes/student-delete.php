<?php

require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/../config/config.php';

require_admin();


if ($_SERVER['REQUEST_METHOD'] !== 'POST') {

    header('Location: students.php');

    exit;
}


if (!verify_csrf_token($_POST['csrf_token'] ?? '')) {

    $_SESSION['error'] =
        'Invalid security token.';

    header('Location: students.php');

    exit;
}


$id =
    (int) ($_POST['id'] ?? 0);


if ($id <= 0) {

    $_SESSION['error'] =
        'Invalid student ID.';

    header('Location: students.php');

    exit;
}


try {

    $stmt = $pdo->prepare("
        UPDATE students

        SET status = 'inactive'

        WHERE id = :id

        LIMIT 1
    ");

    $stmt->execute([
        ':id' => $id
    ]);


    if ($stmt->rowCount() === 0) {

        $_SESSION['error'] =
            'Student was not found or is already inactive.';

    } else {

        $_SESSION['success'] =
            'Student has been deactivated successfully.';
    }


} catch (Throwable $e) {

    error_log(
        'Student deactivation error: ' .
        $e->getMessage()
    );

    $_SESSION['error'] =
        'Unable to deactivate student.';
}


header('Location: students.php');

exit;