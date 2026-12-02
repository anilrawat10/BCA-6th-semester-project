<?php

require_once '../../config/config.php';
require_once '../includes/auth.php';

require_admin();


$stmt = $pdo->query("
    SELECT

        r.*,

        s.student_id,

        s.name AS student_name,

        c.name AS class_name

    FROM ai_recommendations r

    INNER JOIN students s
        ON s.id = r.student_id

    LEFT JOIN classes c
        ON c.id = s.class_id

    ORDER BY
        r.created_at DESC

    LIMIT 100
");

$recommendations =
    $stmt->fetchAll();


$page_title =
    'AI Recommendations';

require_once '../../includes/header.php';
require_once '../../includes/navbar.php';
require_once '../../includes/admin-sidebar.php';
?>

<div class="container-fluid py-4">

    <div class="mb-4">

        <h2 class="fw-bold">
            AI Recommendations
        </h2>

        <p class="text-muted">
            Recommendations generated from
            student academic indicators.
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

                            <th>Type</th>

                            <th>Priority</th>

                            <th>Recommendation</th>

                            <th>Date</th>

                        </tr>

                    </thead>

                    <tbody>

                    <?php foreach (
                        $recommendations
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

                                <small
                                    class="text-muted">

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

                                <?= htmlspecialchars(
                                    ucfirst(
                                        $row[
                                            'recommendation_type'
                                        ]
                                    )
                                ) ?>

                            </td>


                            <td>

                                <?php

                                $priority =
                                    $row['priority'];

                                $badge =
                                    $priority === 'high'
                                        ? 'danger'
                                        : (
                                            $priority === 'medium'
                                                ? 'warning'
                                                : 'success'
                                        );

                                ?>

                                <span class="
                                    badge
                                    bg-<?= $badge ?>
                                ">

                                    <?= htmlspecialchars(
                                        ucfirst(
                                            $priority
                                        )
                                    ) ?>

                                </span>

                            </td>


                            <td>

                                <strong>
                                    <?= htmlspecialchars(
                                        $row['title']
                                    ) ?>
                                </strong>

                                <br>

                                <small>
                                    <?= htmlspecialchars(
                                        $row[
                                            'recommendation'
                                        ]
                                    ) ?>
                                </small>

                            </td>


                            <td>

                                <?= htmlspecialchars(
                                    $row[
                                        'created_at'
                                    ]
                                ) ?>

                            </td>

                        </tr>

                    <?php endforeach; ?>


                    <?php if (!$recommendations): ?>

                        <tr>

                            <td
                                colspan="6"
                                class="text-center
                                       text-muted
                                       py-5">

                                No recommendations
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