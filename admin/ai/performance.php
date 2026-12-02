<?php

require_once '../../config/config.php';
require_once '../includes/auth.php';

require_admin();


$stmt = $pdo->query("
    SELECT
        p.*,

        s.student_id,
        s.name AS student_name,

        c.name AS class_name

    FROM ai_predictions p

    INNER JOIN students s
        ON s.id = p.student_id

    LEFT JOIN classes c
        ON c.id = s.class_id

    INNER JOIN (
        SELECT
            student_id,
            MAX(id) AS latest_id

        FROM ai_predictions

        GROUP BY student_id

    ) latest
        ON latest.latest_id = p.id

    ORDER BY
        p.prediction_date DESC
");


$predictions =
    $stmt->fetchAll();


$page_title =
    'AI Performance Predictions';

require_once '../../includes/header.php';
require_once '../../includes/navbar.php';
require_once '../../includes/admin-sidebar.php';
?>

<div class="container-fluid py-4">

    <div class="mb-4">

        <h2 class="fw-bold">
            AI Performance Predictions
        </h2>

        <p class="text-muted">
            Latest AI-assisted student performance
            predictions.
        </p>

    </div>


    <div class="card border-0 shadow-sm
                rounded-4">

        <div class="card-body">

            <div class="table-responsive">

                <table class="table
                              table-hover
                              align-middle">

                    <thead>

                        <tr>

                            <th>Student</th>

                            <th>Class</th>

                            <th>Attendance</th>

                            <th>Assignments</th>

                            <th>Exam</th>

                            <th>Score</th>

                            <th>Prediction</th>

                            <th>Date</th>

                        </tr>

                    </thead>

                    <tbody>

                    <?php foreach (
                        $predictions
                        as $row
                    ): ?>

                        <tr>

                            <td>

                                <strong>
                                    <?= htmlspecialchars(
                                        $row[
                                            'student_name'
                                        ]
                                    ) ?>
                                </strong>

                                <br>

                                <small class="text-muted">
                                    <?= htmlspecialchars(
                                        $row[
                                            'student_id'
                                        ]
                                    ) ?>
                                </small>

                            </td>


                            <td>
                                <?= htmlspecialchars(
                                    $row[
                                        'class_name'
                                    ] ?? '-'
                                ) ?>
                            </td>


                            <td>
                                <?= number_format(
                                    (float)$row[
                                        'attendance_percentage'
                                    ],
                                    2
                                ) ?>%
                            </td>


                            <td>
                                <?= number_format(
                                    (float)$row[
                                        'assignment_percentage'
                                    ],
                                    2
                                ) ?>%
                            </td>


                            <td>
                                <?= number_format(
                                    (float)$row[
                                        'exam_percentage'
                                    ],
                                    2
                                ) ?>%
                            </td>


                            <td>
                                <strong>
                                    <?= number_format(
                                        (float)$row[
                                            'performance_score'
                                        ],
                                        2
                                    ) ?>%
                                </strong>
                            </td>


                            <td>

                                <?php
                                $prediction =
                                    $row['prediction'];

                                $badge =
                                    'secondary';

                                if (
                                    $prediction
                                    === 'Excellent'
                                ) {
                                    $badge = 'success';
                                } elseif (
                                    $prediction
                                    === 'Good'
                                ) {
                                    $badge = 'primary';
                                } elseif (
                                    $prediction
                                    === 'Average'
                                ) {
                                    $badge = 'warning';
                                } elseif (
                                    $prediction
                                    === 'At Risk'
                                ) {
                                    $badge = 'danger';
                                }
                                ?>

                                <span
                                    class="badge
                                    bg-<?= $badge ?>">

                                    <?= htmlspecialchars(
                                        $prediction
                                    ) ?>

                                </span>

                            </td>


                            <td>
                                <?= htmlspecialchars(
                                    $row[
                                        'prediction_date'
                                    ]
                                ) ?>
                            </td>

                        </tr>

                    <?php endforeach; ?>


                    <?php if (!$predictions): ?>

                        <tr>

                            <td
                                colspan="8"
                                class="text-center
                                       text-muted
                                       py-5">

                                No AI predictions
                                available.

                            </td>

                        </tr>

                    <?php endif; ?>

                    </tbody>

                </table>

            </div>

        </div>

    </div>

</div>


<?php
require_once '../../includes/footer.php';
?>