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


$class_id =
    (int)($_GET['class_id'] ?? 0);


$params = [];

$where = "
    WHERE s.status = 'active'
";


if ($class_id > 0) {

    $where .= "
        AND s.class_id = :class_id
    ";

    $params['class_id'] =
        $class_id;
}


/*
 * This query assumes:
 *
 * attendance_details:
 *   attendance_id
 *   student_id
 *   status
 *
 * attendance:
 *   id
 *   attendance_date
 *
 * If your Phase 1 schema uses different
 * names, adjust the query to match it.
 */

$date_condition =
    report_date_condition(
        'a.attendance_date',
        $from,
        $to,
        $params
    );


$sql = "
    SELECT

        s.student_id,

        s.name,

        c.name AS class_name,

        COUNT(ad.id) AS total_classes,

        SUM(
            CASE
                WHEN ad.status = 'present'
                THEN 1
                ELSE 0
            END
        ) AS present_classes

    FROM students s

    LEFT JOIN classes c
        ON c.id = s.class_id

    LEFT JOIN attendance_details ad
        ON ad.student_id = s.id

    LEFT JOIN attendance a
        ON a.id = ad.attendance_id

    $where

    $date_condition

    GROUP BY
        s.id,
        s.student_id,
        s.name,
        c.name

    ORDER BY s.name
";


$stmt =
    $pdo->prepare($sql);

$stmt->execute($params);

$rows =
    $stmt->fetchAll();


$classes =
    $pdo->query("
        SELECT id, name
        FROM classes
        ORDER BY name
    ")->fetchAll();


$page_title =
    'Attendance Report';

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
                Attendance Report
            </h2>

            <p class="text-muted">
                Student attendance summary.
            </p>

        </div>

        <a
            href="export.php?type=attendance"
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
                        Class
                    </label>

                    <select
                        name="class_id"
                        class="form-select"
                    >

                        <option value="0">
                            All Classes
                        </option>

                        <?php foreach (
                            $classes
                            as $class
                        ): ?>

                            <option
                                value="<?= (int)$class['id'] ?>"
                                <?= $class_id ===
                                    (int)$class['id']
                                    ? 'selected'
                                    : '' ?>
                            >

                                <?= report_escape(
                                    $class['name']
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

                        Generate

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

                <table class="table
                              table-hover">

                    <thead>

                        <tr>

                            <th>Student</th>
                            <th>Class</th>
                            <th>Total Classes</th>
                            <th>Present</th>
                            <th>Attendance %</th>

                        </tr>

                    </thead>

                    <tbody>

                    <?php foreach (
                        $rows
                        as $row
                    ): ?>

                        <?php

                        $total =
                            (int)$row[
                                'total_classes'
                            ];

                        $present =
                            (int)$row[
                                'present_classes'
                            ];

                        $percentage =
                            $total > 0
                                ? (
                                    $present /
                                    $total
                                ) * 100
                                : 0;

                        ?>

                        <tr>

                            <td>
                                <strong>
                                    <?= report_escape(
                                        $row[
                                            'name'
                                        ]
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
                                <?= $total ?>
                            </td>

                            <td>
                                <?= $present ?>
                            </td>

                            <td>

                                <span class="
                                    badge
                                    text-bg-<?=
                                        $percentage >= 75
                                            ? 'success'
                                            : (
                                                $percentage >= 60
                                                    ? 'warning'
                                                    : 'danger'
                                            )
                                    ?>
                                ">

                                    <?= number_format(
                                        $percentage,
                                        2
                                    ) ?>%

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