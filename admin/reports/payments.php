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

$method =
    trim($_GET['method'] ?? '');


$params = [];

$where = "
    WHERE p.status = 'success'
";


$date_condition =
    report_date_condition(
        'p.payment_date',
        $from,
        $to,
        $params
    );


$where .= $date_condition;


$allowed_methods = [
    'cash',
    'bank',
    'other',
    'esewa',
    'khalti'
];


if (
    $method !== ''
    &&
    in_array(
        $method,
        $allowed_methods,
        true
    )
) {

    $where .= "
        AND p.payment_method = :method
    ";

    $params['method'] =
        $method;
}


$stmt = $pdo->prepare("
    SELECT

        p.payment_date,

        p.amount,

        p.payment_method,

        p.transaction_id,

        s.name AS student_name,

        s.student_id

    FROM payments p

    INNER JOIN students s
        ON s.id = p.student_id

    $where

    ORDER BY
        p.payment_date DESC
");

$stmt->execute($params);

$rows =
    $stmt->fetchAll();


$page_title =
    'Payment Report';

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
                Payment Report
            </h2>

            <p class="text-muted">
                Successful payment transactions.
            </p>

        </div>

        <a
            href="export.php?type=payments"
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


    <div class="card
                border-0
                shadow-sm
                rounded-4
                mb-4">

        <div class="card-body">

            <form
                method="GET"
                class="row g-3"
            >

                <div class="col-md-3">

                    <label class="form-label">
                        From
                    </label>

                    <input
                        type="date"
                        name="from"
                        class="form-control"
                        value="<?= report_escape(
                            $from
                        ) ?>"
                    >

                </div>


                <div class="col-md-3">

                    <label class="form-label">
                        To
                    </label>

                    <input
                        type="date"
                        name="to"
                        class="form-control"
                        value="<?= report_escape(
                            $to
                        ) ?>"
                    >

                </div>


                <div class="col-md-3">

                    <label class="form-label">
                        Method
                    </label>

                    <select
                        name="method"
                        class="form-select"
                    >

                        <option value="">
                            All Methods
                        </option>

                        <?php foreach (
                            $allowed_methods
                            as $item
                        ): ?>

                            <option
                                value="<?= $item ?>"
                                <?= $method ===
                                    $item
                                    ? 'selected'
                                    : '' ?>
                            >

                                <?= report_escape(
                                    strtoupper(
                                        $item
                                    )
                                ) ?>

                            </option>

                        <?php endforeach; ?>

                    </select>

                </div>


                <div class="col-md-3
                            d-flex
                            align-items-end">

                    <button
                        class="btn btn-primary
                               w-100"
                    >

                        Filter

                    </button>

                </div>

            </form>

        </div>

    </div>


    <div class="card
                border-0
                shadow-sm
                rounded-4">

        <div class="card-body">

            <div class="table-responsive">

                <table class="
                    table
                    table-hover
                ">

                    <thead>

                        <tr>

                            <th>Date</th>
                            <th>Student</th>
                            <th>Amount</th>
                            <th>Method</th>
                            <th>Transaction ID</th>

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
                                        'payment_date'
                                    ]
                                ) ?>
                            </td>

                            <td>

                                <strong>
                                    <?= report_escape(
                                        $row[
                                            'student_name'
                                        ]
                                    ) ?>
                                </strong>

                                <br>

                                <small>
                                    <?= report_escape(
                                        $row[
                                            'student_id'
                                        ]
                                    ) ?>
                                </small>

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
                                    strtoupper(
                                        $row[
                                            'payment_method'
                                        ]
                                    )
                                ) ?>
                            </td>

                            <td>
                                <?= report_escape(
                                    $row[
                                        'transaction_id'
                                    ]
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