<?php

require_once 'includes/auth.php';

require_student();

$student = current_student();

$class_id = (int)$student['class_id'];


$stmt = $pdo->prepare("
    SELECT
        es.exam_date,
        es.start_time,
        es.end_time,
        es.room,

        e.name AS exam_name,

        s.name AS subject_name

    FROM exam_schedule es

    INNER JOIN exams e
        ON e.id = es.exam_id

    INNER JOIN subjects s
        ON s.id = es.subject_id

    WHERE es.class_id = :class_id

    ORDER BY
        es.exam_date ASC,
        es.start_time ASC
");

$stmt->execute([
    'class_id' => $class_id
]);

$schedules = $stmt->fetchAll();


require_once '../includes/header.php';
require_once '../includes/navbar.php';
require_once '../includes/student-sidebar.php';

?>

<div class="main-content">

<div class="container-fluid py-4">

    <div class="mb-4">

        <h2 class="fw-bold">
            Exam Schedule
        </h2>

        <p class="text-muted">
            Your upcoming and scheduled examinations.
        </p>

    </div>


    <div class="card shadow-sm">

        <div class="table-responsive">

            <table class="table table-hover mb-0">

                <thead>

                    <tr>

                        <th>Exam</th>
                        <th>Subject</th>
                        <th>Date</th>
                        <th>Start</th>
                        <th>End</th>
                        <th>Room</th>

                    </tr>

                </thead>

                <tbody>

                <?php if (!$schedules): ?>

                    <tr>

                        <td colspan="6"
                            class="text-center py-4">

                            No examination schedule available.

                        </td>

                    </tr>

                <?php else: ?>

                    <?php foreach ($schedules as $schedule): ?>

                        <tr>

                            <td>
                                <?= htmlspecialchars(
                                    $schedule['exam_name']
                                ); ?>
                            </td>

                            <td>
                                <?= htmlspecialchars(
                                    $schedule['subject_name']
                                ); ?>
                            </td>

                            <td>
                                <?= htmlspecialchars(
                                    $schedule['exam_date']
                                ); ?>
                            </td>

                            <td>
                                <?= htmlspecialchars(
                                    $schedule['start_time']
                                ); ?>
                            </td>

                            <td>
                                <?= htmlspecialchars(
                                    $schedule['end_time']
                                ); ?>
                            </td>

                            <td>
                                <?= htmlspecialchars(
                                    $schedule['room'] ?? '-'
                                ); ?>
                            </td>

                        </tr>

                    <?php endforeach; ?>

                <?php endif; ?>

                </tbody>

            </table>

        </div>

    </div>

</div>

</div>

<?php require_once '../includes/footer.php'; ?>