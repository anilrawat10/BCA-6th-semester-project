<?php

require_once '../../config/config.php';
require_once '../includes/auth.php';

require_admin();

$month = $_GET['month'] ?? date('Y-m');

if (!preg_match('/^\d{4}-\d{2}$/', $month)) {
    $month = date('Y-m');
}

$start_date = $month . '-01';

$end_date = date(
    'Y-m-t',
    strtotime($start_date)
);


/*
|--------------------------------------------------------------------------
| Total Income
|--------------------------------------------------------------------------
*/

$stmt = $pdo->prepare("
    SELECT COALESCE(SUM(amount), 0)
    FROM payments
    WHERE status = 'success'
      AND payment_date BETWEEN :start_date AND :end_date
");

$stmt->execute([
    'start_date' => $start_date,
    'end_date' => $end_date
]);

$total_income = (float)$stmt->fetchColumn();


/*
|--------------------------------------------------------------------------
| Total Expense
|--------------------------------------------------------------------------
*/

$stmt = $pdo->prepare("
    SELECT COALESCE(SUM(amount), 0)
    FROM expenses
    WHERE expense_date BETWEEN :start_date AND :end_date
");

$stmt->execute([
    'start_date' => $start_date,
    'end_date' => $end_date
]);

$total_expense = (float)$stmt->fetchColumn();


$net_balance = $total_income - $total_expense;


/*
|--------------------------------------------------------------------------
| Expense Category Breakdown
|--------------------------------------------------------------------------
*/

$stmt = $pdo->prepare("
    SELECT
        category,
        SUM(amount) AS total
    FROM expenses
    WHERE expense_date BETWEEN :start_date AND :end_date
    GROUP BY category
    ORDER BY total DESC
");

$stmt->execute([
    'start_date' => $start_date,
    'end_date' => $end_date
]);

$category_data = $stmt->fetchAll();


/*
|--------------------------------------------------------------------------
| Daily Income
|--------------------------------------------------------------------------
*/

$stmt = $pdo->prepare("
    SELECT
        DAY(payment_date) AS day,
        SUM(amount) AS total
    FROM payments
    WHERE status = 'success'
      AND payment_date BETWEEN :start_date AND :end_date
    GROUP BY DAY(payment_date)
    ORDER BY day
");

$stmt->execute([
    'start_date' => $start_date,
    'end_date' => $end_date
]);

$income_daily = $stmt->fetchAll();


/*
|--------------------------------------------------------------------------
| Daily Expenses
|--------------------------------------------------------------------------
*/

$stmt = $pdo->prepare("
    SELECT
        DAY(expense_date) AS day,
        SUM(amount) AS total
    FROM expenses
    WHERE expense_date BETWEEN :start_date AND :end_date
    GROUP BY DAY(expense_date)
    ORDER BY day
");

$stmt->execute([
    'start_date' => $start_date,
    'end_date' => $end_date
]);

$expense_daily = $stmt->fetchAll();


require_once '../../includes/header.php';
require_once '../../includes/navbar.php';
require_once '../../includes/admin-sidebar.php';
?>

<div class="main-content">

<div class="container-fluid py-4">

    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>
            <h2 class="fw-bold">
                <i class="fa-solid fa-chart-line"></i>
                Finance Report
            </h2>

            <p class="text-muted">
                Financial summary for <?= htmlspecialchars($month); ?>
            </p>
        </div>

        <a href="expenses.php"
           class="btn btn-secondary">

            <i class="fa-solid fa-arrow-left"></i>
            Expenses

        </a>

    </div>


    <!-- Month -->

    <div class="card shadow-sm mb-4">

        <div class="card-body">

            <form method="GET"
                  class="row g-3 align-items-end">

                <div class="col-md-4">

                    <label class="form-label">
                        Select Month
                    </label>

                    <input type="month"
                           name="month"
                           value="<?= htmlspecialchars($month); ?>"
                           class="form-control">

                </div>

                <div class="col-md-3">

                    <button class="btn btn-primary">

                        <i class="fa-solid fa-filter"></i>
                        Generate

                    </button>

                </div>

            </form>

        </div>

    </div>


    <!-- Financial Cards -->

    <div class="row mb-4">

        <div class="col-md-4 mb-3">

            <div class="card shadow-sm border-0">

                <div class="card-body">

                    <div class="text-muted">
                        Total Income
                    </div>

                    <h2 class="fw-bold text-success">
                        Rs. <?= number_format($total_income, 2); ?>
                    </h2>

                </div>

            </div>

        </div>


        <div class="col-md-4 mb-3">

            <div class="card shadow-sm border-0">

                <div class="card-body">

                    <div class="text-muted">
                        Total Expenses
                    </div>

                    <h2 class="fw-bold text-danger">
                        Rs. <?= number_format($total_expense, 2); ?>
                    </h2>

                </div>

            </div>

        </div>


        <div class="col-md-4 mb-3">

            <div class="card shadow-sm border-0">

                <div class="card-body">

                    <div class="text-muted">
                        Net Balance
                    </div>

                    <h2 class="fw-bold">
                        Rs. <?= number_format($net_balance, 2); ?>
                    </h2>

                </div>

            </div>

        </div>

    </div>


    <!-- Chart -->

    <div class="card shadow-sm mb-4">

        <div class="card-header">

            <h5 class="mb-0">
                Income vs Expenses
            </h5>

        </div>

        <div class="card-body">

            <canvas id="financeChart"
                    height="100"></canvas>

        </div>

    </div>


    <!-- Expense Breakdown -->

    <div class="card shadow-sm">

        <div class="card-header">

            <h5 class="mb-0">
                Expense by Category
            </h5>

        </div>

        <div class="card-body">

            <?php if (!$category_data): ?>

                <p class="text-muted">
                    No expenses recorded for this month.
                </p>

            <?php else: ?>

                <div class="table-responsive">

                    <table class="table table-bordered">

                        <thead>

                            <tr>
                                <th>Category</th>
                                <th>Total</th>
                            </tr>

                        </thead>

                        <tbody>

                        <?php foreach ($category_data as $row): ?>

                            <tr>

                                <td>
                                    <?= htmlspecialchars($row['category']); ?>
                                </td>

                                <td class="fw-bold">
                                    Rs.
                                    <?= number_format(
                                        (float)$row['total'],
                                        2
                                    ); ?>
                                </td>

                            </tr>

                        <?php endforeach; ?>

                        </tbody>

                    </table>

                </div>

            <?php endif; ?>

        </div>

    </div>

</div>

</div>


<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>

const incomeData = <?= json_encode($income_daily); ?>;
const expenseData = <?= json_encode($expense_daily); ?>;

const incomeMap = {};
const expenseMap = {};

incomeData.forEach(item => {
    incomeMap[item.day] = Number(item.total);
});

expenseData.forEach(item => {
    expenseMap[item.day] = Number(item.total);
});

const days = Array.from(
    {length: <?= (int)date('t', strtotime($start_date)); ?>},
    (_, i) => i + 1
);

const incomeValues = days.map(day =>
    incomeMap[day] || 0
);

const expenseValues = days.map(day =>
    expenseMap[day] || 0
);

new Chart(
    document.getElementById('financeChart'),
    {
        type: 'line',

        data: {
            labels: days,

            datasets: [
                {
                    label: 'Income',
                    data: incomeValues,
                    tension: 0.3
                },
                {
                    label: 'Expenses',
                    data: expenseValues,
                    tension: 0.3
                }
            ]
        },

        options: {
            responsive: true,

            scales: {
                y: {
                    beginAtZero: true
                }
            }
        }
    }
);

</script>

<?php require_once '../../includes/footer.php'; ?>