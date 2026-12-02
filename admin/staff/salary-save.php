<?php

require_once '../../config/config.php';
require_once '../includes/auth.php';

require_admin();

$staff_id = filter_input(
    INPUT_GET,
    'staff_id',
    FILTER_VALIDATE_INT
);

$month = $_GET['month'] ?? date('Y-m');

if (!$staff_id || !preg_match('/^\d{4}-\d{2}$/', $month)) {

    $_SESSION['error'] = 'Invalid salary information.';

    header('Location: salary.php');

    exit;
}

$salary_month = $month . '-01';


try {

    /*
     * Get active staff member
     */

    $stmt = $pdo->prepare("
        SELECT id, basic_salary
        FROM staff
        WHERE id = :id
          AND status = 'active'
        LIMIT 1
    ");

    $stmt->execute([
        'id' => $staff_id
    ]);

    $staff = $stmt->fetch();


    if (!$staff) {

        $_SESSION['error'] =
            'Staff member not found.';

        header('Location: salary.php');

        exit;
    }


    /*
     * Check duplicate salary
     */

    $stmt = $pdo->prepare("
        SELECT id
        FROM salary
        WHERE staff_id = :staff_id
          AND salary_month = :salary_month
        LIMIT 1
    ");

    $stmt->execute([
        'staff_id' => $staff_id,
        'salary_month' => $salary_month
    ]);


    if ($stmt->fetch()) {

        $_SESSION['error'] =
            'Salary for this month already exists.';

        header(
            'Location: salary.php?month=' .
            urlencode($month)
        );

        exit;
    }


    /*
     * Initial salary
     */

    $basic_salary = (float)$staff['basic_salary'];

    $allowance = 0;

    $deduction = 0;

    $net_salary =
        $basic_salary
        + $allowance
        - $deduction;


    $stmt = $pdo->prepare("
        INSERT INTO salary
        (
            staff_id,
            salary_month,
            basic_salary,
            allowance,
            deduction,
            net_salary
        )
        VALUES
        (
            :staff_id,
            :salary_month,
            :basic_salary,
            :allowance,
            :deduction,
            :net_salary
        )
    ");

    $stmt->execute([

        'staff_id' => $staff_id,

        'salary_month' => $salary_month,

        'basic_salary' => $basic_salary,

        'allowance' => $allowance,

        'deduction' => $deduction,

        'net_salary' => $net_salary

    ]);


    $_SESSION['success'] =
        'Salary generated successfully.';

} catch (Throwable $e) {

    error_log(
        'Salary generation error: ' .
        $e->getMessage()
    );

    $_SESSION['error'] =
        'Unable to generate salary.';
}


header(
    'Location: salary.php?month=' .
    urlencode($month)
);

exit;