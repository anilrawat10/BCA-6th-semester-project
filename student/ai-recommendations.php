<?php

require_once '../config/config.php';
require_once '../includes/ai-functions.php';
require_once 'includes/auth.php';

require_student();

$student =
    current_student();

$student_id =
    (int)$student['id'];


/*
 * Latest recommendations.
 */

$stmt = $pdo->prepare("
    SELECT *

    FROM ai_recommendations

    WHERE student_id = :student_id

    ORDER BY
        created_at DESC,
        id DESC

    LIMIT 20
");

$stmt->execute([
    'student_id' =>
        $student_id
]);

$recommendations =
    $stmt->fetchAll();


/*
 * Current attendance alert.
 */

$stmt = $pdo->prepare("
    SELECT *

    FROM attendance_alerts

    WHERE student_id = :student_id

    AND status = 'active'

    ORDER BY
        created_at DESC

    LIMIT 1
");

$stmt->execute([
    'student_id' =>
        $student_id
]);

$attendance_alert =
    $stmt->fetch();


$page_title =
    'AI Recommendations';

require_once '../includes/header.php';
require_once '../includes/navbar.php';
require_once '../includes/student-sidebar.php';
?>

<div class="container-fluid py-4">

    <div class="mb-4">

        <h2 class="fw-bold">
            AI Recommendations
        </h2>

        <p class="text-muted mb-0">
            Personalized suggestions based on
            your academic activity.
        </p>

    </div>


    <?php if ($attendance_alert): ?>

        <div class="alert
                    alert-<?= $attendance_alert['risk_level'] === 'high'
                        ? 'danger'
                        : 'warning' ?>">

            <i class="fa-solid fa-triangle-exclamation me-2"></i>

            <strong>
                Attendance Alert:
            </strong>

            <?= htmlspecialchars(
                $attendance_alert['message']
            ) ?>

            <br>

            <small>
                Current attendance:
                <?= number_format(
                    (float)$attendance_alert[
                        'attendance_percentage'
                    ],
                    2
                ) ?>%
            </small>

        </div>

    <?php endif; ?>


    <div class="row g-4">

        <?php foreach (
            $recommendations
            as $item
        ): ?>

            <?php

            $priority =
                $item['priority'];

            $card_class =
                'border-secondary';

            $icon =
                'fa-circle-info';

            if ($priority === 'high') {

                $card_class =
                    'border-danger';

                $icon =
                    'fa-triangle-exclamation';

            } elseif (
                $priority === 'medium'
            ) {

                $card_class =
                    'border-warning';

                $icon =
                    'fa-lightbulb';

            } else {

                $card_class =
                    'border-success';

                $icon =
                    'fa-circle-check';
            }

            ?>

            <div class="col-md-6 col-xl-4">

                <div class="
                    card
                    h-100
                    shadow-sm
                    rounded-4
                    <?= $card_class ?>
                ">

                    <div class="card-body">

                        <div class="d-flex
                                    justify-content-between
                                    align-items-start">

                            <div>

                                <span class="badge
                                    text-bg-<?= $priority === 'high'
                                        ? 'danger'
                                        : (
                                            $priority === 'medium'
                                                ? 'warning'
                                                : 'success'
                                        ) ?>">

                                    <?= htmlspecialchars(
                                        ucfirst($priority)
                                    ) ?>

                                </span>

                            </div>

                            <i class="
                                fa-solid
                                <?= $icon ?>
                                fs-4
                            "></i>

                        </div>


                        <h5 class="fw-bold mt-3">

                            <?= htmlspecialchars(
                                $item['title']
                            ) ?>

                        </h5>


                        <p class="text-muted mb-0">

                            <?= nl2br(
                                htmlspecialchars(
                                    $item[
                                        'recommendation'
                                    ]
                                )
                            ) ?>

                        </p>

                    </div>

                </div>

            </div>

        <?php endforeach; ?>


        <?php if (!$recommendations): ?>

            <div class="col-12">

                <div class="card
                            border-0
                            shadow-sm
                            rounded-4">

                    <div class="card-body
                                text-center
                                py-5">

                        <i class="
                            fa-solid
                            fa-lightbulb
                            fa-3x
                            text-muted
                            mb-3
                        "></i>

                        <h4>
                            No recommendations yet
                        </h4>

                        <p class="text-muted">
                            Generate an AI analysis
                            to receive personalized
                            recommendations.
                        </p>

                    </div>

                </div>

            </div>

        <?php endif; ?>

    </div>


    <div class="mt-4">

        <form method="POST"
              action="generate-ai-recommendations.php">

            <?= csrf_field(); ?>

            <button
                type="submit"
                class="btn btn-primary">

                <i class="
                    fa-solid
                    fa-wand-magic-sparkles
                    me-1
                "></i>

                Generate New Recommendations

            </button>

        </form>

    </div>


    <div class="alert alert-info mt-4">

        <i class="fa-solid fa-circle-info me-2"></i>

        These recommendations are AI-assisted
        guidance based on available academic
        records. They are not official academic
        grades or disciplinary decisions.

    </div>

</div>


<?php
require_once '../includes/footer.php';
?>