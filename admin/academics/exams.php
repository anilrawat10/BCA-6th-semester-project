<?php

require_once __DIR__ . '/../includes/auth.php';
require_admin();

require_once __DIR__ . '/../../config/config.php';

$stmt = $pdo->query("
    SELECT
        e.*,
        COUNT(es.id) AS schedule_count
    FROM exams e
    LEFT JOIN exam_schedule es
        ON es.exam_id = e.id
    GROUP BY e.id
    ORDER BY e.id DESC
");

$exams = $stmt->fetchAll();

$page_title = 'Exams';

require_once __DIR__ . '/../../includes/header.php';
require_once __DIR__ . '/../../includes/navbar.php';
require_once __DIR__ . '/../../includes/admin-sidebar.php';
?>

<div class="container-fluid py-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2>Exams</h2>
            <p class="text-muted mb-0">
                Manage examinations and academic sessions.
            </p>
        </div>

        <a href="exam-save.php" class="btn btn-success">
            <i class="fa-solid fa-plus"></i>
            Create Exam
        </a>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">

            <div class="table-responsive">

                <table class="table table-hover align-middle">

                    <thead>
                    <tr>
                        <th>#</th>
                        <th>Exam</th>
                        <th>Academic Session</th>
                        <th>Date</th>
                        <th>Schedules</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                    </thead>

                    <tbody>

                    <?php if (!$exams): ?>

                        <tr>
                            <td colspan="7"
                                class="text-center text-muted py-4">
                                No exams found.
                            </td>
                        </tr>

                    <?php else: ?>

                        <?php foreach ($exams as $exam): ?>

                            <tr>

                                <td>
                                    <?= (int)$exam['id'] ?>
                                </td>

                                <td>
                                    <strong>
                                        <?= htmlspecialchars($exam['name']) ?>
                                    </strong>
                                </td>

                                <td>
                                    <?= htmlspecialchars(
                                        $exam['academic_session']
                                    ) ?>
                                </td>

                                <td>
                                    <?= $exam['exam_date']
                                        ? htmlspecialchars($exam['exam_date'])
                                        : '-'
                                    ?>
                                </td>

                                <td>
                                    <span class="badge bg-info">
                                        <?= (int)$exam['schedule_count'] ?>
                                    </span>
                                </td>

                                <td>

                                    <?php
                                    $badge = match ($exam['status']) {
                                        'published' => 'success',
                                        'completed' => 'primary',
                                        'cancelled' => 'danger',
                                        default => 'secondary'
                                    };
                                    ?>

                                    <span class="badge bg-<?= $badge ?>">
                                        <?= htmlspecialchars(
                                            ucfirst($exam['status'])
                                        ) ?>
                                    </span>

                                </td>

                                <td>

                                    <div class="btn-group">

                                        <a
                                            href="exam-save.php?id=<?= (int)$exam['id'] ?>"
                                            class="btn btn-sm btn-outline-primary">
                                            <i class="fa-solid fa-pen"></i>
                                        </a>

                                        <a
                                            href="exam-schedule.php?exam_id=<?= (int)$exam['id'] ?>"
                                            class="btn btn-sm btn-outline-success">
                                            <i class="fa-solid fa-calendar"></i>
                                        </a>

                                        <a
                                            href="marks-entry.php?exam_id=<?= (int)$exam['id'] ?>"
                                            class="btn btn-sm btn-outline-warning">
                                            <i class="fa-solid fa-marker"></i>
                                        </a>

                                        <a
                                            href="class-result.php?exam_id=<?= (int)$exam['id'] ?>"
                                            class="btn btn-sm btn-outline-info">
                                            <i class="fa-solid fa-chart-column"></i>
                                        </a>

                                        <a
                                            href="exam-delete.php?id=<?= (int)$exam['id'] ?>"
                                            class="btn btn-sm btn-outline-danger"
                                            onclick="return confirm('Delete this exam and its related data?');">
                                            <i class="fa-solid fa-trash"></i>
                                        </a>

                                    </div>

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

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>