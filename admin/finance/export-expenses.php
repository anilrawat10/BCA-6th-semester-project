<?php

require_once '../../config/config.php';
require_once '../includes/auth.php';

require_admin();

$start_date = $_GET['start_date'] ?? date('Y-m-01');
$end_date = $_GET['end_date'] ?? date('Y-m-t');

$stmt = $pdo->prepare("
    SELECT
        expense_title,
        category,
        amount,
        expense_date,
        payment_method,
        reference_no,
        description
    FROM expenses
    WHERE expense_date BETWEEN :start_date AND :end_date
    ORDER BY expense_date ASC
");

$stmt->execute([
    'start_date' => $start_date,
    'end_date' => $end_date
]);

$expenses = $stmt->fetchAll();

header('Content-Type: text/csv; charset=utf-8');

header(
    'Content-Disposition: attachment; filename="gyan-kendra-expenses.csv"'
);

$output = fopen('php://output', 'w');

fputcsv($output, [
    'Expense Title',
    'Category',
    'Amount',
    'Date',
    'Payment Method',
    'Reference',
    'Description'
]);

foreach ($expenses as $expense) {

    fputcsv($output, [
        $expense['expense_title'],
        $expense['category'],
        $expense['amount'],
        $expense['expense_date'],
        $expense['payment_method'],
        $expense['reference_no'],
        $expense['description']
    ]);
}

fclose($output);
exit;