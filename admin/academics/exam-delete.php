<?php

require_once __DIR__ . '/../includes/auth.php';
require_admin();

require_once __DIR__ . '/../../config/config.php';

$id = (int)($_GET['id'] ?? 0);

if ($id <= 0) {
    $_SESSION['error'] = 'Invalid exam.';
    header('Location: exams.php');
    exit;
}

try {

    $stmt = $pdo->prepare("
        DELETE FROM exams
        WHERE id = :id
    ");

    $stmt->execute(['id' => $id]);

    $_SESSION['success'] = 'Exam deleted successfully.';

} catch (Throwable $e) {

    error_log(
        'Exam delete error: ' . $e->getMessage()
    );

    $_SESSION['error'] =
        'Unable to delete exam.';
}

header('Location: exams.php');
exit;