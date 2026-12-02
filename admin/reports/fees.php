<?php

require_once '../../config/config.php';
require_once '../../includes/report-functions.php';
require_once '../includes/auth.php';

require_admin();


$search =
    trim($_GET['search'] ?? '');


$params = [];

$where = "
    WHERE 1 = 1
";


if ($search !== '') {

    $where .= "
        AND (
            s.name LIKE :search
            OR s.student_id LIKE :search
            OR s.admission_no LIKE :search
        )
    ";

    $params['search'] =
        '%' . $search . '%';
}


$stmt = $pdo->prepare("
    SELECT

        s.id,

        s.student_id,

        s.name,

        c.name AS class_name,

        COALESCE(
            (
                SELECT SUM(f.amount)
                FROM fees f
                WHERE f.student_id = s.id
            ),
            0
        ) AS total_fee,

        COALESCE(
            (
                SELECT SUM(p.amount)
                FROM payments p
                WHERE p.student_id = s.id
                AND p.status = 'success'
            ),
            0
        ) AS total_paid

    FROM students s

    LEFT JOIN classes c
        ON c.id = s.class_id

    $where

    ORDER BY s.name
");

$stmt->execute($params);

$rows =
    $stmt->fetchAll();


$page_title =
    'Fee Report';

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
                Fee Report
            </h2>

            <p class="text-muted">
                Fee collection and outstanding balance.
            </p>

        </div>

        <a
            href="export.php?type=fees"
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

                <div class="col-md-9">

                    <input
                        type="text"
                        name="search"
                        class="form-control"
                        placeholder="
                            Student name /
                            Student ID /
                            Admission No.
                        "
                        value="<?= report_escape(
                            $search
                        ) ?>"
                    >

                </div>

                <div class="col-md-3">

                    <button
                        class="btn btn-primary
                               w-100"
                    >

                        Search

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

                            <th>Student</th>
                            <th>Class</th>
                            <th>Total Fee</th>
                            <th>Paid</th>
                            <th>Outstanding</th>
                            <th>Status</th>

                        </tr>

                    </thead>

                    <tbody>

                    <?php foreach (
                        $rows
                        as $row
                    ): ?>

                        <?php

                        $total =
                            (float)$row[
                                'total_fee'
                            ];

                        $paid =
                            (float)$row[
                                'total_paid'
                            ];

                        $outstanding =
                            max(
                                0,
                                $total - $paid
                            );

                        ?>

                        <tr>

                            <td>

                                <strong>
                                    <?= report_escape(
                                        $row['name']
                                    ) ?>
                                </strong>

                                <br>

                                <small
                                    class="text-muted">

                                    <?= report_escape(
                                        $row[
                                            'student_id'
                                        ]
                                    ) ?>

                                </small>

                            </td>

                            <td>
                                <?= report_escape(
                                    $row[
                                        'class_name'
                                    ] ?? '-'
                                ) ?>
                            </td>

                            <td>
                                <?= report_money(
                                    $total
                                ) ?>
                            </td>

                            <td>
                                <?= report_money(
                                    $paid
                                ) ?>
                            </td>

                            <td>
                                <?= report_money(
                                    $outstanding
                                ) ?>
                            </td>

                            <td>

                                <span class="
                                    badge
                                    text-bg-<?=
                                        $outstanding <= 0
                                            ? 'success'
                                            : 'warning'
                                    ?>
                                ">

                                    <?= $outstanding <= 0
                                        ? 'Paid'
                                        : 'Pending' ?>

                                </span>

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