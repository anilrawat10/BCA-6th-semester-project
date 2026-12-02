<?php

require_once '../config/config.php';
require_once '../includes/ai-functions.php';
require_once 'includes/auth.php';

require_student();

$student = current_student();

$student_id = (int)$student['id'];

$prediction =
    get_latest_ai_prediction(
        $pdo,
        $student_id
    );


$page_title =
    'AI Performance Prediction';

require_once '../includes/header.php';
require_once '../includes/navbar.php';
require_once '../includes/student-sidebar.php';
?>

<div class="container-fluid py-4">

    <div class="d-flex justify-content-between
                align-items-center mb-4">

        <div>
            <h2 class="fw-bold">
                AI Performance Prediction
            </h2>

            <p class="text-muted mb-0">
                AI-assisted analysis of your
                academic performance.
            </p>
        </div>

    </div>


    <?php if ($prediction): ?>

        <div class="row g-4">

            <!-- Prediction -->

            <div class="col-lg-4">

                <div class="card shadow-sm
                            border-0 rounded-4 h-100">

                    <div class="card-body text-center">

                        <div class="mb-3">

                            <i class="fa-solid
                                      fa-brain fa-3x
                                      text-primary">
                            </i>

                        </div>

                        <h6 class="text-muted">
                            Predicted Performance
                        </h6>

                        <h2 class="fw-bold">
                            <?= htmlspecialchars(
                                $prediction['prediction']
                            ) ?>
                        </h2>

                        <div class="display-5
                                    fw-bold">

                            <?= number_format(
                                (float)$prediction[
                                    'performance_score'
                                ],
                                2
                            ) ?>%

                        </div>

                        <small class="text-muted">
                            Performance Score
                        </small>

                    </div>

                </div>

            </div>


            <!-- Inputs -->

            <div class="col-lg-8">

                <div class="card shadow-sm
                            border-0 rounded-4">

                    <div class="card-body">

                        <h5 class="fw-bold mb-4">
                            Performance Indicators
                        </h5>

                        <div class="row g-4">

                            <div class="col-md-6">

                                <label class="text-muted">
                                    Attendance
                                </label>

                                <h4>
                                    <?= number_format(
                                        (float)$prediction[
                                            'attendance_percentage'
                                        ],
                                        2
                                    ) ?>%
                                </h4>

                                <div class="progress">

                                    <div
                                        class="progress-bar"
                                        style="width:
                                        <?= min(
                                            100,
                                            (float)$prediction[
                                                'attendance_percentage'
                                            ]
                                        ) ?>%">
                                    </div>

                                </div>

                            </div>


                            <div class="col-md-6">

                                <label class="text-muted">
                                    Assignment Completion
                                </label>

                                <h4>
                                    <?= number_format(
                                        (float)$prediction[
                                            'assignment_percentage'
                                        ],
                                        2
                                    ) ?>%
                                </h4>

                                <div class="progress">

                                    <div
                                        class="progress-bar"
                                        style="width:
                                        <?= min(
                                            100,
                                            (float)$prediction[
                                                'assignment_percentage'
                                            ]
                                        ) ?>%">
                                    </div>

                                </div>

                            </div>


                            <div class="col-md-6">

                                <label class="text-muted">
                                    Exam Performance
                                </label>

                                <h4>
                                    <?= number_format(
                                        (float)$prediction[
                                            'exam_percentage'
                                        ],
                                        2
                                    ) ?>%
                                </h4>

                                <div class="progress">

                                    <div
                                        class="progress-bar"
                                        style="width:
                                        <?= min(
                                            100,
                                            (float)$prediction[
                                                'exam_percentage'
                                            ]
                                        ) ?>%">
                                    </div>

                                </div>

                            </div>


                            <div class="col-md-6">

                                <label class="text-muted">
                                    Previous Result
                                </label>

                                <h4>
                                    <?= number_format(
                                        (float)$prediction[
                                            'previous_result'
                                        ],
                                        2
                                    ) ?>%
                                </h4>

                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </div>


        <div class="alert alert-info mt-4">

            <i class="fa-solid fa-circle-info"></i>

            AI predictions are estimates based on
            available academic data. They should be
            used as guidance rather than as a final
            academic result.

        </div>


    <?php else: ?>

        <div class="card border-0 shadow-sm
                    rounded-4">

            <div class="card-body text-center py-5">

                <i class="fa-solid fa-brain
                          fa-3x text-muted mb-3">
                </i>

                <h4>
                    No prediction available
                </h4>

                <p class="text-muted">
                    Your AI performance prediction
                    has not been generated yet.
                </p>

            </div>

        </div>

    <?php endif; ?>

</div>


<?php
require_once '../includes/footer.php';
?>