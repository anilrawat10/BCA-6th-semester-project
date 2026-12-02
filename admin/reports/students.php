<?php

require_once '../../config/config.php';
require_once '../../includes/report-functions.php';
require_once '../includes/auth.php';

require_admin();


$search =
    trim($_GET['search'] ?? '');

$class_id =
    (int)($_GET['class_id'] ?? 0);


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


if ($class_id > 0) {

    $where .= "
        AND s.class_id = :class_id
    ";

    $params['class_id'] =
        $class_id;
}


$stmt = $pdo->prepare("
    SELECT

        s.student_id,

        s.admission_no,

        s.name,

        s.gender,

        s.phone,

        c.name AS class_name,

        s.status,

        s.admission_date

    FROM students s

    LEFT JOIN classes c
        ON c.id = s.class_id

    $where

    ORDER BY s.name
");

$stmt->execute($params);

$students =
    $stmt->fetchAll();


$classes =
    $pdo->query("
        SELECT id, name
        FROM classes
        ORDER BY name
    ")->fetchAll();


$page_title =
    'Student Report';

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
                Student Report
            </h2>

            <p class="text-muted mb-0">
                Student information report.
            </p>

        </div>

        <a
            href="export.php?type=students"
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

                <div class="col-md-5">

                    <label class="form-label">
                        Search
                    </label>

                    <input
                        type="text"
                        name="search"
                        class="form-control"
                        value="<?= report_escape(
                            $search
                        ) ?>"
                        placeholder="Name / Student ID"
                    >

                </div>


                <div class="col-md-4">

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

                        <i class="
                            fa-solid
                            fa-filter
                            me-1
                        "></i>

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
                    align-middle
                ">

                    <thead>

                        <tr>

                            <th>Student ID</th>
                            <th>Name</th>
                            <th>Admission No.</th>
                            <th>Class</th>
                            <th>Gender</th>
                            <th>Phone</th>
                            <th>Status</th>

                        </tr>

                    </thead>

                    <tbody>

                    <?php foreach (
                        $students
                        as $student
                    ): ?>

                        <tr>

                            <td>
                                <?= report_escape(
                                    $student[
                                        'student_id'
                                    ]
                                ) ?>
                            </td>

                            <td>
                                <strong>
                                    <?= report_escape(
                                        $student[
                                            'name'
                                        ]
                                    ) ?>
                                </strong>
                            </td>

                            <td>
                                <?= report_escape(
                                    $student[
                                        'admission_no'
                                    ]
                                ) ?>
                            </td>

                            <td>
                                <?= report_escape(
                                    $student[
                                        'class_name'
                                    ] ?? '-'
                                ) ?>
                            </td>

                            <td>
                                <?= report_escape(
                                    $student[
                                        'gender'
                                    ] ?? '-'
                                ) ?>
                            </td>

                            <td>
                                <?= report_escape(
                                    $student[
                                        'phone'
                                    ] ?? '-'
                                ) ?>
                            </td>

                            <td>

                                <span class="
                                    badge
                                    text-bg-<?=
                                        $student[
                                            'status'
                                        ] === 'active'
                                            ? 'success'
                                            : 'secondary'
                                    ?>
                                ">

                                    <?= report_escape(
                                        ucfirst(
                                            $student[
                                                'status'
                                            ]
                                        )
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