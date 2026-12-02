<?php

require_once '../../config/config.php';
require_once '../includes/auth.php';

require_admin();

$month = $_GET['month'] ?? date('Y-m');

if (!preg_match('/^\d{4}-\d{2}$/', $month)) {
    $month = date('Y-m');
}

$salary_month = $month . '-01';


$stmt = $pdo->prepare("
    SELECT
        s.staff_code,
        s.full_name,
        s.department,
        s.designation,

        sal.basic_salary,
        sal.allowance,
        sal.deduction,
        sal.net_salary,
        sal.payment_status,
        sal.payment_date,
        sal.payment_method

    FROM salary sal

    INNER JOIN staff s
        ON s.id = sal.staff_id

    WHERE sal.salary_month = :salary_month

    ORDER BY s.full_name
");

$stmt->execute([
    'salary_month' => $salary_month
]);

$payroll = $stmt->fetchAll();


$total_basic = 0;
$total_allowance = 0;
$total_deduction = 0;
$total_net = 0;

foreach ($payroll as $row) {

    $total_basic += (float)$row['basic_salary'];

    $total_allowance += (float)$row['allowance'];

    $total_deduction += (float)$row['deduction'];

    $total_net += (float)$row['net_salary'];
}


require_once '../../includes/header.php';
require_once '../../includes/navbar.php';
require_once '../../includes/admin-sidebar.php';

?>

<div class="main-content">

<div class="container-fluid py-4">

    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>

            <h2 class="fw-bold">

                <i class="fa-solid fa-file-invoice-dollar"></i>

                Payroll Report

            </h2>

            <p class="text-muted">
                Monthly salary report.
            </p>

        </div>

        <button onclick="window.print()"
                class="btn btn-outline-primary">

            <i class="fa-solid fa-print"></i>

            Print

        </button>

    </div>


    <div class="card shadow-sm mb-4">

        <div class="card-body">

            <form method="GET"
                  class="row g-3 align-items-end">

                <div class="col-md-4">

                    <label class="form-label">
                        Month
                    </label>

                    <input type="month"
                           name="month"
                           class="form-control"
                           value="<?= htmlspecialchars($month); ?>">

                </div>

                <div class="col-md-3">

                    <button class="btn btn-primary">

                        Generate Report

                    </button>

                </div>

            </form>

        </div>

    </div>


    <div class="row mb-4">

        <div class="col-md-3">

            <div class="card shadow-sm">

                <div class="card-body">

                    <small class="text-muted">
                        Basic Salary
                    </small>

                    <h4>
                        Rs.
                        <?= number_format(
                            $total_basic,
                            2
                        ); ?>
                    </h4>

                </div>

            </div>

        </div>


        <div class="col-md-3">

            <div class="card shadow-sm">

                <div class="card-body">

                    <small class="text-muted">
                        Allowance
                    </small>

                    <h4>
                        Rs.
                        <?= number_format(
                            $total_allowance,
                            2
                        ); ?>
                    </h4>

                </div>

            </div>

        </div>


        <div class="col-md-3">

            <div class="card shadow-sm">

                <div class="card-body">

                    <small class="text-muted">
                        Deduction
                    </small>

                    <h4>
                        Rs.
                        <?= number_format(
                            $total_deduction,
                            2
                        ); ?>
                    </h4>

                </div>

            </div>

        </div>


        <div class="col-md-3">

            <div class="card shadow-sm">

                <div class="card-body">

                    <small class="text-muted">
                        Net Payroll
                    </small>

                    <h4 class="text-success">

                        Rs.
                        <?= number_format(
                            $total_net,
                            2
                        ); ?>

                    </h4>

                </div>

            </div>

        </div>

    </div>


    <div class="card shadow-sm">

        <div class="card-body">

            <div class="table-responsive">

                <table class="table table-bordered">

                    <thead>

                        <tr>

                            <th>Staff Code</th>
                            <th>Name</th>
                            <th>Department</th>
                            <th>Basic</th>
                            <th>Allowance</th>
                            <th>Deduction</th>
                            <th>Net Salary</th>
                            <th>Status</th>

                        </tr>

                    </thead>

                    <tbody>

                    <?php foreach ($payroll as $row): ?>

                        <tr>

                            <td>
                                <?= htmlspecialchars(
                                    $row['staff_code']
                                ); ?>
                            </td>

                            <td>
                                <?= htmlspecialchars(
                                    $row['full_name']
                                ); ?>
                            </td>

                            <td>
                                <?= htmlspecialchars(
                                    $row['department'] ?? '-'
                                ); ?>
                            </td>

                            <td>
                                Rs.
                                <?= number_format(
                                    (float)$row['basic_salary'],
                                    2
                                ); ?>
                            </td>

                            <td>
                                Rs.
                                <?= number_format(
                                    (float)$row['allowance'],
                                    2
                                ); ?>
                            </td>

                            <td>
                                Rs.
                                <?= number_format(
                                    (float)$row['deduction'],
                                    2
                                ); ?>
                            </td>

                            <td class="fw-bold">

                                Rs.
                                <?= number_format(
                                    (float)$row['net_salary'],
                                    2
                                ); ?>

                            </td>

                            <td>

                                <?php if (
                                    $row['payment_status']
                                    === 'paid'
                                ): ?>

                                    <span class="badge bg-success">
                                        Paid
                                    </span>

                                <?php else: ?>

                                    <span class="badge bg-warning text-dark">
                                        Pending
                                    </span>

                                <?php endif; ?>

                            </td>

                        </tr>

                    <?php endforeach; ?>

                    <?php if (!$payroll): ?>

                        <tr>

                            <td colspan="8"
                                class="text-center">

                                No payroll records found.

                            </td>

                        </tr>

                    <?php endif; ?>

                    </tbody>

                </table>

            </div>

        </div>

    </div>

</div>

</div>

<?php require_once '../../includes/footer.php'; ?>