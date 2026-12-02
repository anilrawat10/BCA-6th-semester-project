<?php

require_once __DIR__ . '/../includes/auth.php';
require_admin();

require_once __DIR__ . '/../../config/config.php';

$exam_id = (int)($_GET['exam_id'] ?? 0);

if ($exam_id <= 0) {
    header('Location: exams.php');
    exit;
}

$stmt = $pdo->prepare("
    SELECT *
    FROM exams
    WHERE id = :id
    LIMIT 1
");

$stmt->execute(['id' => $exam_id]);

$exam = $stmt->fetch();

if (!$exam) {
    $_SESSION['error'] = 'Exam not found.';
    header('Location: exams.php');
    exit;
}

$stmt = $pdo->prepare("
    SELECT
        es.*,
        c.name AS class_name,
        s.name AS subject_name
    FROM exam_schedule es
    INNER JOIN classes c
        ON c.id = es.class_id
    INNER JOIN subjects s
        ON s.id = es.subject_id
    WHERE es.exam_id = :exam_id
    ORDER BY es.exam_date ASC, es.start_time ASC
");

$stmt->execute(['exam_id' => $exam_id]);

$schedules = $stmt->fetchAll();

$page_title = 'Exam Schedule';

require_once __DIR__ . '/../../includes/header.php';
require_once __DIR__ . '/../../includes/navbar.php';
require_once __DIR__ . '/../../includes/admin-sidebar.php';
?>

<div class="container-fluid py-4">

    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>

            <h2>
                <?= htmlspecialchars($exam['name']) ?>
            </h2>

            <p class="text-muted">
                <?= htmlspecialchars($exam['academic_session']) ?>
            </p>

        </div>

        <a
            href="schedule-save.php?exam_id=<?= $exam_id ?>"
            class="btn btn-success">

            <i class="fa-solid fa-plus"></i>
            Add Schedule

        </a>

    </div>

    <div class="card shadow-sm">

        <div class="card-body">

            <div class="table-responsive">

                <table class="table table-hover">

                    <thead>

                    <tr>
                        <th>Date</th>
                        <th>Class</th>
                        <th>Subject</th>
                        <th>Time</th>
                        <th>Room</th>
                        <th>Action</th>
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
                                    $schedule['class_name']
                                ) ?>
                            </td>

                            <td>
                                <?= htmlspecialchars(
                                    $schedule['subject_name']
                                ) ?>
                            </td>

                            <td>
                                <?= htmlspecialchars(
                                    substr($schedule['start_time'], 0, 5)
                                ) ?>
                                -
                                <?= htmlspecialchars(
                                    substr($schedule['end_time'], 0, 5)
                                ) ?>
                            </td>

                            <td>
                                <?= htmlspecialchars(
                                    $schedule['room'] ?? '-'
                                ) ?>
                            </td>

                            <td>

                                <a
                                    href="schedule-save.php?id=<?= (int)$schedule['id'] ?>&exam_id=<?= $exam_id ?>"
                                    class="btn btn-sm btn-outline-primary">

                                    <i class="fa-solid fa-pen"></i>

                                </a>

                            </td>

                        </tr>

                    <?php endforeach; ?>

                    <?php if (!$schedules): ?>

                        <tr>
                            <td
                                colspan="6"
                                class="text-center text-muted">
                                No schedule found.
                            </td>
                        </tr>

                    <?php endif; ?>

                    </tbody>

                </table>

            </div>

        </div>

    </div>

</div>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>