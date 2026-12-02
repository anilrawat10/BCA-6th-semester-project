<?php

require_once '../../config/config.php';
require_once '../../includes/report-functions.php';
require_once '../includes/auth.php';

require_admin();


$from =
    valid_report_date(
        $_GET['from'] ?? null
    );

$to =
    valid_report_date(
        $_GET['to'] ?? null
    );


$params = [];

$where = "WHERE 1 = 1";


$where .=
    report_date_condition(
        'e.expense_date',
        $from,
        $to,
        $params
    );


$stmt = $pdo->prepare("
    SELECT

        e.expense_date,

        e.category,

        e.amount,

        e.payment_method,

        e.description

    FROM expenses e

    $where

    ORDER BY
        e.expense_date DESC
");

$stmt->execute($params);

$rows =
    $stmt->fetchAll();


$total_expenses = 0;

foreach (
    $rows
    as $row
) {

    $total_expenses +=
        (float)$row['amount'];
}


$page_title =
    'Expense Report';

require_once '../../includes/header.php';
require_once '../../includes/navbar.php';
require_once '../../includes/admin-sidebar.php';
?>

<div class="container-fluid py-4">

    <div class="d-flex
                justify-content-between
                align-items-center
                mb-4">

        <div>

            <h2 class="fw-bold">
                Expense Report
            </h2>

            <p class="text-muted">
                School expense records.
            </p>

        </div>

        <a
            href="export.php?type=expenses"
            class="btn btn-success"
        >

            <i class="
                fa-solid
                fa-file-csv
                me-1
            "></i>

            Export CSV

        </a>

    </div>


    <div class="
        card
        border-0
        shadow-sm
        rounded-4
        mb-4
    ">

        <div class="card-body">

            <div class="row">

                <div class="col-md-4">

                    <small
                        class="text-muted">

                        Total Expenses

                    </small>

                    <h3 class="fw-bold">

                        <?= report_money(
                            $total_expenses
                        ) ?>

                    </h3>

                </div>

            </div>

        </div>

    </div>


    <div class="
        card
        border-0
        shadow-sm
        rounded-4
    ">

        <div class="card-body">

            <div class="table-responsive">

                <table class="
                    table
                    table-hover
                ">

                    <thead>

                        <tr>

                            <th>Date</th>
                            <th>Category</th>
                            <th>Amount</th>
                            <th>Method</th>
                            <th>Description</th>

                        </tr>

                    </thead>

                    <tbody>

                    <?php foreach (
                        $rows
                        as $row
                    ): ?>

                        <tr>

                            <td>
                                <?= report_escape(
                                    $row[
                                        'expense_date'
                                    ]
                                ) ?>
                            </td>

                            <td>
                                <?= report_escape(
                                    $row[
                                        'category'
                                    ]
                                ) ?>
                            </td>

                            <td>
                                <?= report_money(
                                    (float)$row[
                                        'amount'
                                    ]
                                ) ?>
                            </td>

                            <td>
                                <?= report_escape(
                                    $row[
                                        'payment_method'
                                    ] ?? '-'
                                ) ?>
                            </td>

                            <td>
                                <?= report_escape(
                                    $row[
                                        'description'
                                    ] ?? '-'
                                ) ?>
                            </td>

                        </tr>

                    <?php endforeach; ?>

                    </tbody>

                </table>

            </div>

        </div>

    </div>

</div>

<?php
require_once '../../includes/footer.php';
?>