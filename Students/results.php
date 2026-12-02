<?php

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../includes/student-auth.php';

require_student();

$student_id = (int)($_SESSION['student_id'] ?? 0);
$exam_id = (int)($_GET['exam_id'] ?? 0);

$stmt = $pdo->prepare("
    SELECT
        r.*,
        e.name AS exam_name,
        e.academic_session
    FROM results r
    INNER JOIN exams e
        ON e.id = r.exam_id
    WHERE r.student_id = :student_id
      AND (:exam_id = 0 OR r.exam_id = :exam_id)
    ORDER BY r.id DESC
");

$stmt->execute([
    'student_id' => $student_id,
    'exam_id' => $exam_id
]);

$results = $stmt->fetchAll();

$page_title = 'My Results';

require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/navbar.php';
require_once __DIR__ . '/../includes/student-sidebar.php';
?>

<div class="container-fluid py-4">

    <h2>My Results</h2>

    <?php foreach ($results as $result): ?>

        <div class="card shadow-sm mt-4">

            <div class="card-header">

                <h5 class="mb-1">
                    <?= htmlspecialchars(
                        $result['exam_name']
                    ) ?>
                </h5>

                <small class="text-muted">
                    Academic Session:
                    <?= htmlspecialchars(
                        $result['academic_session']
                    ) ?>
                </small>

            </div>

            <div class="card-body">

                <div class="row text-center g-3">

                    <div class="col-md-3">

                        <div class="border rounded p-3">

                            <small>Total Marks</small>

                            <h4>
                                <?= number_format(
                                    (float)$result['total_marks'],
                                    2
                                ) ?>
                            </h4>

                        </div>

                    </div>

                    <div class="col-md-3">

                        <div class="border rounded p-3">

                            <small>Obtained Marks</small>

                            <h4>
                                <?= number_format(
                                    (float)$result['obtained_marks'],
                                    2
                                ) ?>
                            </h4>

                        </div>

                    </div>

                    <div class="col-md-3">

                        <div class="border rounded p-3">

                            <small>Percentage</small>

                            <h4>
                                <?= number_format(
                                    (float)$result['percentage'],
                                    2
                                ) ?>%
                            </h4>

                        </div>

                    </div>

                    <div class="col-md-3">

                        <div class="border rounded p-3">

                            <small>Grade</small>

                            <h4>
                                <?= htmlspecialchars(
                                    $result['grade']
                                ) ?>
                            </h4>

                            <span class="badge bg-<?=
                                $result['result_status'] === 'Pass'
                                    ? 'success'
                                    : 'danger'
                            ?>">

                                <?= htmlspecialchars(
                                    $result['result_status']
                                ) ?>

                            </span>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    <?php endforeach; ?>

    <?php if (!$results): ?>

        <div class="alert alert-info mt-4">
            No results are available yet.
        </div>

    <?php endif; ?>

</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>