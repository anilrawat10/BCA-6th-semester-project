<?php

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../includes/student-auth.php';

require_student();

$student_id = (int)($_SESSION['student_id'] ?? 0);

$stmt = $pdo->prepare("
    SELECT DISTINCT
        e.id,
        e.name,
        e.academic_session,
        e.exam_date,
        e.status
    FROM exams e
    INNER JOIN exam_schedule es
        ON es.exam_id = e.id
    INNER JOIN students s
        ON s.class_id = es.class_id
    WHERE s.id = :student_id
      AND e.status != 'cancelled'
    ORDER BY e.id DESC
");

$stmt->execute([
    'student_id' => $student_id
]);

$exams = $stmt->fetchAll();

$page_title = 'My Exams';

require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/navbar.php';
require_once __DIR__ . '/../includes/student-sidebar.php';
?>

<div class="container-fluid py-4">

    <h2>My Examinations</h2>

    <div class="row g-4 mt-2">

        <?php foreach ($exams as $exam): ?>

            <div class="col-md-6 col-xl-4">

                <div class="card shadow-sm h-100">

                    <div class="card-body">

                        <h5>
                            <?= htmlspecialchars(
                                $exam['name']
                            ) ?>
                        </h5>

                        <p class="text-muted">
                            Academic Session:
                            <?= htmlspecialchars(
                                $exam['academic_session']
                            ) ?>
                        </p>

                        <?php if ($exam['exam_date']): ?>

                            <p>
                                <i class="fa-solid fa-calendar"></i>
                                <?= htmlspecialchars(
                                    $exam['exam_date']
                                ) ?>
                            </p>

                        <?php endif; ?>

                        <a
                            href="exam-schedule.php?exam_id=<?= (int)$exam['id'] ?>"
                            class="btn btn-outline-success">

                            View Schedule

                        </a>

                        <a
                            href="results.php?exam_id=<?= (int)$exam['id'] ?>"
                            class="btn btn-outline-primary">

                            Result

                        </a>

                    </div>

                </div>

            </div>

        <?php endforeach; ?>

    </div>

</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>