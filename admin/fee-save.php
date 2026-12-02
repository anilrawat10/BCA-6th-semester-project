<?php

require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/../config/config.php';

require_admin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: fees.php');
    exit;
}


if (!verify_csrf_token($_POST['csrf_token'] ?? '')) {

    $_SESSION['error'] =
        'Invalid security token.';

    header('Location: fee-add.php');
    exit;
}


$student_id =
    (int) ($_POST['student_id'] ?? 0);

$fee_type =
    trim($_POST['fee_type'] ?? '');

$amount =
    (float) ($_POST['amount'] ?? 0);

$due_date =
    trim($_POST['due_date'] ?? '');

$academic_session =
    trim($_POST['academic_session'] ?? '');

$description =
    trim($_POST['description'] ?? '');


$errors = [];


if ($student_id <= 0) {
    $errors[] = 'Please select a student.';
}

if ($fee_type === '') {
    $errors[] = 'Fee type is required.';
}

if ($amount <= 0) {
    $errors[] = 'Fee amount must be greater than zero.';
}


// Check student

$stmt = $pdo->prepare("
    SELECT id
    FROM students
    WHERE id = :id
    AND status = 'active'
    LIMIT 1
");

$stmt->execute([
    ':id' => $student_id
]);

if (!$stmt->fetch()) {
    $errors[] = 'Selected student does not exist.';
}


if (!empty($errors)) {

    $_SESSION['error'] =
        implode('<br>', $errors);

    header('Location: fee-add.php');
    exit;
}


try {

    $stmt = $pdo->prepare("
        INSERT INTO fees
        (
            student_id,
            fee_type,
            amount,
            due_date,
            academic_session,
            description,
            status
        )

        VALUES
        (
            :student_id,
            :fee_type,
            :amount,
            :due_date,
            :academic_session,
            :description,
            'pending'
        )
    ");

    $stmt->execute([

        ':student_id' =>
            $student_id,

        ':fee_type' =>
            $fee_type,

        ':amount' =>
            $amount,

        ':due_date' =>
            $due_date !== ''
                ? $due_date
                : null,

        ':academic_session' =>
            $academic_session !== ''
                ? $academic_session
                : null,

        ':description' =>
            $description !== ''
                ? $description
                : null
    ]);


    $_SESSION['success'] =
        'Fee assigned successfully.';


    header('Location: fees.php');
    exit;


} catch (Throwable $e) {

    error_log(
        'Fee creation error: ' .
        $e->getMessage()
    );

    $_SESSION['error'] =
        'Unable to assign fee.';

    header('Location: fee-add.php');
    exit;
}