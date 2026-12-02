<?php

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../includes/student-auth.php';

require_student();

$student_id = (int)($_SESSION['student_id'] ?? 0);
$exam_id = (int)($_GET['exam_id'] ?? 0);

$stmt = $pdo->prepare("
    SELECT
        es.*,
        e.name AS exam_name,
        e.academic_session,
        c.name AS class_name,
        s.name AS subject_name
    FROM exam_schedule es

    INNER JOIN exams e
        ON e.id = es.exam_id

    INNER JOIN classes c
        ON c.id = es.class_id

    INNER JOIN subjects s
        ON s.id = es.subject_id

    INNER JOIN students st
        ON st.class_id = es.class_id

    WHERE es.exam_id = :exam_id
      AND st.id = :student_id

    ORDER BY es.exam_date, es.start_time
");

$stmt->execute([
    'exam_id' => $exam_id,
    'student_id' => $student_id
]);

$schedules = $stmt->fetchAll();

$page_title = 'Exam Schedule';

require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/navbar.php';
require_once __DIR__ . '/../includes/student-sidebar.php';
?>

<div class="container-fluid py-4">

    <h2>Exam Schedule</h2>

    <div class="card shadow-sm mt-4">

        <div class="card-body">

            <div class="table-responsive">

                <table class="table table-bordered">

                    <thead>

                    <tr>
                        <th>Date</th>
                        <th>Subject</th>
                        <th>Time</th>
                        <th>Room</th>
                        <th>Instructions</th>
                    </tr>

                    </thead>

                    <tbody>

                    <?php foreach ($schedules as $schedule): ?>

                        <tr>

                            <td>
                                <?= htmlspecialchars(
                                    $schedule['exam_date']
                                ) ?>
                            </td>

                            <td>
                                <?= htmlspecialchars(
                                    $schedule['subject_name']
                                ) ?>
                            </td>

                            <td>
                                <?= htmlspecialchars(
                                    substr(
                                        $schedule['start_time'],
                                        0,
                                        5
                                    )
                                ) ?>
                                -
                                <?= htmlspecialchars(
                                    substr(
                                        $schedule['end_time'],
                                        0,
                                        5
                                    )
                                ) ?>
                            </td>

                            <td>
                                <?= htmlspecialchars(
                                    $schedule['room'] ?? '-'
                                ) ?>
                            </td>

                            <td>
                                <?= htmlspecialchars(
                                    $schedule['instructions'] ?? '-'
                                ) ?>
                            </td>

                        </tr>

                    <?php endforeach; ?>

                    <?php if (!$schedules): ?>

                        <tr>

                            <td
                                colspan="5"
                                class="text-center text-muted">

                                No examination schedule found.

                            </td>

                        </tr>

                    <?php endif; ?>

                    </tbody>

                </table>

            </div>

        </div>

    </div>

</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>