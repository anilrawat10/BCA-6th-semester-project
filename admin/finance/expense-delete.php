<?php

require_once '../../config/config.php';
require_once '../includes/auth.php';

require_admin();

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id) {
    $_SESSION['error'] = 'Invalid expense ID.';
    header('Location: expenses.php');
    exit;
}

try {

    $stmt = $pdo->prepare("
        DELETE FROM expenses
        WHERE id = :id
    ");

    $stmt->execute([
        'id' => $id
    ]);

    if ($stmt->rowCount() > 0) {
        $_SESSION['success'] = 'Expense deleted successfully.';
    } else {
        $_SESSION['error'] = 'Expense not found.';
    }

} catch (Throwable $e) {

    error_log('Expense delete error: ' . $e->getMessage());

    $_SESSION['error'] = 'Unable to delete expense.';
}

header('Location: expenses.php');
exit;