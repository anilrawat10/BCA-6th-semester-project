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
        s.id AS staff_id,
        s.staff_code,
        s.full_name,
        s.department,
        s.designation,
        s.basic_salary AS current_basic_salary,

        sal.id AS salary_id,
        sal.salary_month,
        sal.basic_salary,
        sal.allowance,
        sal.deduction,
        sal.net_salary,
        sal.payment_status,
        sal.payment_date,
        sal.payment_method,
        sal.transaction_id

    FROM staff s

    LEFT JOIN salary sal
        ON sal.staff_id = s.id
        AND sal.salary_month = :salary_month

    WHERE s.status = 'active'

    ORDER BY s.full_name ASC
");

$stmt->execute([
    'salary_month' => $salary_month
]);

$salary_rows = $stmt->fetchAll();


require_once '../../includes/header.php';
require_once '../../includes/navbar.php';
require_once '../../includes/admin-sidebar.php';

?>

<div class="main-content">

<div class="container-fluid py-4">

    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>

            <h2 class="fw-bold">

                <i class="fa-solid fa-money-check-dollar"></i>

                Salary Management

            </h2>

            <p class="text-muted">
                Manage monthly staff payroll.
            </p>

        </div>

        <a href="payroll-report.php"
           class="btn btn-outline-success">

            <i class="fa-solid fa-chart-column"></i>

            Payroll Report

        </a>

    </div>


    <?php if (function_exists('display_alerts')): ?>

        <?php display_alerts(); ?>

    <?php endif; ?>


    <div class="card shadow-sm mb-4">

        <div class="card-body">

            <form method="GET"
                  class="row g-3 align-items-end">

                <div class="col-md-4">

                    <label class="form-label">
                        Salary Month
                    </label>

                    <input type="month"
                           name="month"
                           value="<?= htmlspecialchars($month); ?>"
                           class="form-control">

                </div>

                <div class="col-md-3">

                    <button class="btn btn-primary">

                        <i class="fa-solid fa-filter"></i>

                        Load Payroll

                    </button>

                </div>

            </form>

        </div>

    </div>


    <div class="card shadow-sm">

        <div class="card-header">

            <h5 class="mb-0">
                Payroll — <?= htmlspecialchars($month); ?>
            </h5>

        </div>

        <div class="card-body p-0">

            <div class="table-responsive">

                <table class="table table-hover mb-0">

                    <thead>

                        <tr>

                            <th>Staff</th>
                            <th>Department</th>
                            <th>Basic</th>
                            <th>Allowance</th>
                            <th>Deduction</th>
                            <th>Net Salary</th>
                            <th>Status</th>
                            <th>Action</th>

                        </tr>

                    </thead>

                    <tbody>

                    <?php foreach ($salary_rows as $row): ?>

                        <tr>

                            <td>

                                <strong>
                                    <?= htmlspecialchars(
                                        $row['full_name']
                                    ); ?>
                                </strong>

                                <br>

                                <small class="text-muted">

                                    <?= htmlspecialchars(
                                        $row['staff_code']
                                    ); ?>

                                </small>

                            </td>


                            <td>

                                <?= htmlspecialchars(
                                    $row['department'] ?? '-'
                                ); ?>

                            </td>


                            <td>

                                Rs.
                                <?= number_format(
                                    (float)(
                                        $row['basic_salary']
                                        ?? $row['current_basic_salary']
                                    ),
                                    2
                                ); ?>

                            </td>


                            <td>

                                Rs.
                                <?= number_format(
                                    (float)($row['allowance'] ?? 0),
                                    2
                                ); ?>

                            </td>


                            <td>

                                Rs.
                                <?= number_format(
                                    (float)($row['deduction'] ?? 0),
                                    2
                                ); ?>

                            </td>


                            <td class="fw-bold">

                                <?php if ($row['salary_id']): ?>

                                    Rs.
                                    <?= number_format(
                                        (float)$row['net_salary'],
                                        2
                                    ); ?>

                                <?php else: ?>

                                    <span class="text-muted">
                                        Not generated
                                    </span>

                                <?php endif; ?>

                            </td>


                            <td>

                                <?php if (!$row['salary_id']): ?>

                                    <span class="badge bg-warning text-dark">
                                        Not Generated
                                    </span>

                                <?php elseif ($row['payment_status'] === 'paid'): ?>

                                    <span class="badge bg-success">
                                        Paid
                                    </span>

                                <?php else: ?>

                                    <span class="badge bg-danger">
                                        Pending
                                    </span>

                                <?php endif; ?>

                            </td>


                            <td>

                                <?php if (!$row['salary_id']): ?>

                                    <a href="salary-save.php?staff_id=<?= (int)$row['staff_id']; ?>&month=<?= urlencode($month); ?>"
                                       class="btn btn-sm btn-primary">

                                        Generate

                                    </a>

                                <?php elseif ($row['payment_status'] === 'pending'): ?>

                                    <a href="salary-pay.php?id=<?= (int)$row['salary_id']; ?>"
                                       class="btn btn-sm btn-success">

                                        Pay

                                    </a>

                                <?php else: ?>

                                    <span class="text-success">

                                        <i class="fa-solid fa-check"></i>

                                        Paid

                                    </span>

                                <?php endif; ?>

                            </td>

                        </tr>

                    <?php endforeach; ?>

                    <?php if (!$salary_rows): ?>

                        <tr>

                            <td colspan="8"
                                class="text-center py-4">

                                No active staff found.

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