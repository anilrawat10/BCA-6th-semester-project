<?php

require_once '../../config/config.php';
require_once '../includes/auth.php';

require_student();

$student =
    current_student();

$student_id =
    (int)$student['id'];


/*
 * Results.
 */

$stmt = $pdo->prepare("
    SELECT

        e.name AS exam_name,

        r.percentage,

        r.grade,

        r.result_status,

        r.created_at

    FROM results r

    INNER JOIN exams e
        ON e.id = r.exam_id

    WHERE r.student_id = :student_id

    ORDER BY
        r.created_at DESC
");

$stmt->execute([
    'student_id' =>
        $student_id
]);

$results =
    $stmt->fetchAll();


/*
 * Attendance.
 */

$attendance =
    get_student_attendance_percentage(
        $pdo,
        $student_id
);


$page_title =
    'Academic Report';

require_once '../../includes/header.php';
require_once '../../includes/navbar.php';
require_once '../../includes/student-sidebar.php';
?>

<div class="container-fluid py-4">

    <div class="mb-4">

        <h2 class="fw-bold">
            My Academic Report
        </h2>

        <p class="text-muted">
            <?= htmlspecialchars(
                $student['name']
            ) ?>
        </p>

    </div>


    <div class="card
                border-0
                shadow-sm
                rounded-4
                mb-4">

        <div class="card-body">

            <h5>
                Attendance
            </h5>

            <h2 class="fw-bold">

                <?= number_format(
                    $attendance,
                    2
                ) ?>%

            </h2>

        </div>

    </div>


    <div class="card
                border-0
                shadow-sm
                rounded-4">

        <div class="card-body">

            <h5 class="mb-3">
                Examination Results
            </h5>

            <div class="table-responsive">

                <table class="
                    table
                    table-hover
                ">

                    <thead>

                        <tr>

                            <th>Exam</th>
                            <th>Percentage</th>
                            <th>Grade</th>
                            <th>Status</th>

                        </tr>

                    </thead>

                    <tbody>

                    <?php foreach (
                        $results
                        as $result
                    ): ?>

                        <tr>

                            <td>
                                <?= htmlspecialchars(
                                    $result[
                                        'exam_name'
                                    ]
                                ) ?>
                            </td>

                            <td>
                                <?= number_format(
                                    (float)$result[
                                        'percentage'
                                    ],
                                    2
                                ) ?>%
                            </td>

                            <td>
                                <?= htmlspecialchars(
                                    $result['grade']
                                ) ?>
                            </td>

                            <td>
                                <?= htmlspecialchars(
                                    $result[
                                        'result_status'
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