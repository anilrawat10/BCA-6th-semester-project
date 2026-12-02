<?php

require_once '../../config/config.php';
require_once '../includes/auth.php';

require_admin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: staff.php');
    exit;
}

if (!verify_csrf_token($_POST['csrf_token'] ?? '')) {

    $_SESSION['error'] = 'Invalid security token.';

    header('Location: staff.php?action=add');

    exit;
}


$staff_code = trim($_POST['staff_code'] ?? '');
$full_name = trim($_POST['full_name'] ?? '');
$gender = $_POST['gender'] ?? 'other';
$phone = trim($_POST['phone'] ?? '');
$email = trim($_POST['email'] ?? '');
$department = trim($_POST['department'] ?? '');
$designation = trim($_POST['designation'] ?? '');
$joining_date = $_POST['joining_date'] ?? '';
$basic_salary = (float)($_POST['basic_salary'] ?? 0);
$address = trim($_POST['address'] ?? '');


if ($staff_code === '' || $full_name === '') {

    $_SESSION['error'] = 'Staff code and name are required.';

    header('Location: staff.php?action=add');

    exit;
}


if (!in_array($gender, ['male', 'female', 'other'], true)) {

    $_SESSION['error'] = 'Invalid gender.';

    header('Location: staff.php?action=add');

    exit;
}


if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) {

    $_SESSION['error'] = 'Invalid email address.';

    header('Location: staff.php?action=add');

    exit;
}


if ($basic_salary < 0) {

    $_SESSION['error'] = 'Salary cannot be negative.';

    header('Location: staff.php?action=add');

    exit;
}


$date = DateTime::createFromFormat(
    'Y-m-d',
    $joining_date
);

if (!$date || $date->format('Y-m-d') !== $joining_date) {

    $_SESSION['error'] = 'Invalid joining date.';

    header('Location: staff.php?action=add');

    exit;
}


try {

    $stmt = $pdo->prepare("
        INSERT INTO staff
        (
            staff_code,
            full_name,
            gender,
            phone,
            email,
            address,
            department,
            designation,
            joining_date,
            basic_salary
        )
        VALUES
        (
            :staff_code,
            :full_name,
            :gender,
            :phone,
            :email,
            :address,
            :department,
            :designation,
            :joining_date,
            :basic_salary
        )
    ");

    $stmt->execute([

        'staff_code' => $staff_code,

        'full_name' => $full_name,

        'gender' => $gender,

        'phone' => $phone !== '' ? $phone : null,

        'email' => $email !== '' ? $email : null,

        'address' => $address !== '' ? $address : null,

        'department' => $department !== '' ? $department : null,

        'designation' => $designation !== '' ? $designation : null,

        'joining_date' => $joining_date,

        'basic_salary' => $basic_salary

    ]);


    $_SESSION['success'] =
        'Staff member added successfully.';

} catch (PDOException $e) {

    error_log(
        'Staff save error: ' . $e->getMessage()
    );

    if ((int)$e->errorInfo[1] === 1062) {

        $_SESSION['error'] =
            'Staff code already exists.';

    } else {

        $_SESSION['error'] =
            'Unable to save staff member.';
    }
}


header('Location: staff.php');
exit;