<?php

require_once '../../config/config.php';
require_once '../includes/auth.php';

require_admin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: expenses.php');
    exit;
}

if (!verify_csrf_token($_POST['csrf_token'] ?? '')) {
    $_SESSION['error'] = 'Invalid security token.';
    header('Location: expenses.php?action=add');
    exit;
}

$title = trim($_POST['expense_title'] ?? '');
$category = trim($_POST['category'] ?? '');
$amount = (float)($_POST['amount'] ?? 0);
$expense_date = $_POST['expense_date'] ?? '';
$payment_method = $_POST['payment_method'] ?? 'cash';
$reference_no = trim($_POST['reference_no'] ?? '');
$description = trim($_POST['description'] ?? '');

$allowed_methods = [
    'cash',
    'bank',
    'online',
    'other'
];

if ($title === '') {
    $_SESSION['error'] = 'Expense title is required.';
    header('Location: expenses.php?action=add');
    exit;
}

if ($category === '') {
    $_SESSION['error'] = 'Expense category is required.';
    header('Location: expenses.php?action=add');
    exit;
}

if ($amount <= 0) {
    $_SESSION['error'] = 'Expense amount must be greater than zero.';
    header('Location: expenses.php?action=add');
    exit;
}

$date_object = DateTime::createFromFormat('Y-m-d', $expense_date);

if (!$date_object || $date_object->format('Y-m-d') !== $expense_date) {
    $_SESSION['error'] = 'Invalid expense date.';
    header('Location: expenses.php?action=add');
    exit;
}

if (!in_array($payment_method, $allowed_methods, true)) {
    $_SESSION['error'] = 'Invalid payment method.';
    header('Location: expenses.php?action=add');
    exit;
}

try {

    $stmt = $pdo->prepare("
        INSERT INTO expenses
        (
            expense_title,
            category,
            amount,
            expense_date,
            payment_method,
            reference_no,
            description,
            created_by
        )
        VALUES
        (
            :title,
            :category,
            :amount,
            :expense_date,
            :payment_method,
            :reference_no,
            :description,
            :created_by
        )
    ");

    $stmt->execute([
        'title' => $title,
        'category' => $category,
        'amount' => $amount,
        'expense_date' => $expense_date,
        'payment_method' => $payment_method,
        'reference_no' => $reference_no !== '' ? $reference_no : null,
        'description' => $description !== '' ? $description : null,
        'created_by' => $_SESSION['user_id'] ?? null
    ]);

    $_SESSION['success'] = 'Expense added successfully.';

} catch (Throwable $e) {

    error_log('Expense save error: ' . $e->getMessage());

    $_SESSION['error'] = 'Unable to save expense.';
}

header('Location: expenses.php');
exit;