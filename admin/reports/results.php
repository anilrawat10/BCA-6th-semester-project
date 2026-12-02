<?php

require_once '../../config/config.php';
require_once '../../includes/report-functions.php';
require_once '../includes/auth.php';

require_admin();


$exam_id =
    (int)($_GET['exam_id'] ?? 0);


$params = [];

$where = "";


if ($exam_id > 0) {

    $where = "
        WHERE r.exam_id = :exam_id
    ";

    $params['exam_id'] =
        $exam_id;
}


$stmt = $pdo->prepare("
    SELECT

        r.percentage,

        r.grade,

        r.result_status,

        s.student_id,

        s.name AS student_name,

        c.name AS class_name,

        e.name AS exam_name

    FROM results r

    INNER JOIN students s
        ON s.id = r.student_id

    LEFT JOIN classes c
        ON c.id = s.class_id

    INNER JOIN exams e
        ON e.id = r.exam_id

    $where

    ORDER BY
        c.name,
        s.name
");

$stmt->execute($params);

$rows =
    $stmt->fetchAll();


$exams =
    $pdo->query("
        SELECT id, name
        FROM exams
        ORDER BY id DESC
    ")->fetchAll();


$page_title =
    'Result Report';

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
                Result Report
            </h2>

            <p class="text-muted">
                Examination result summary.
            </p>

        </div>

        <a
            href="export.php?type=results"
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

            <form
                method="GET"
                class="row g-3"
            >

                <div class="col-md-9">

                    <select
                        name="exam_id"
                        class="form-select"
                    >

                        <option value="0">
                            All Exams
                        </option>

                        <?php foreach (
                            $exams
                            as $exam
                        ): ?>

                            <option
                                value="<?= (int)$exam['id'] ?>"
                                <?= $exam_id ===
                                    (int)$exam['id']
                                    ? 'selected'
                                    : '' ?>
                            >

                                <?= report_escape(
                                    $exam['name']
                                ) ?>

                            </option>

                        <?php endforeach; ?>

                    </select>

                </div>


                <div class="col-md-3">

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

                            <th>Student</th>
                            <th>Class</th>
                            <th>Exam</th>
                            <th>Percentage</th>
                            <th>Grade</th>
                            <th>Status</th>

                        </tr>

                    </thead>

                    <tbody>

                    <?php foreach (
                        $rows
                        as $row
                    ): ?>

                        <tr>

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
                                <?= report_escape(
                                    $row[
                                        'class_name'
                                    ] ?? '-'
                                ) ?>
                            </td>

                            <td>
                                <?= report_escape(
                                    $row[
                                        'exam_name'
                                    ]
                                ) ?>
                            </td>

                            <td>
                                <?= number_format(
                                    (float)$row[
                                        'percentage'
                                    ],
                                    2
                                ) ?>%
                            </td>

                            <td>
                                <?= report_escape(
                                    $row['grade']
                                ) ?>
                            </td>

                            <td>

                                <span class="
                                    badge
                                    text-bg-<?=
                                        $row[
                                            'result_status'
                                        ] === 'Pass'
                                            ? 'success'
                                            : 'danger'
                                    ?>
                                ">

                                    <?= report_escape(
                                        $row[
                                            'result_status'
                                        ]
                                    ) ?>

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