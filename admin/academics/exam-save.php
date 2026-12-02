<?php

require_once __DIR__ . '/../includes/auth.php';
require_admin();

require_once __DIR__ . '/../../config/config.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

$exam = [
    'id' => 0,
    'name' => '',
    'academic_session' => '',
    'exam_date' => '',
    'description' => '',
    'status' => 'draft'
];

if ($id > 0) {

    $stmt = $pdo->prepare("
        SELECT *
        FROM exams
        WHERE id = :id
        LIMIT 1
    ");

    $stmt->execute(['id' => $id]);

    $existing = $stmt->fetch();

    if (!$existing) {
        $_SESSION['error'] = 'Exam not found.';
        header('Location: exams.php');
        exit;
    }

    $exam = $existing;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (!verify_csrf_token($_POST['csrf_token'] ?? '')) {
        $_SESSION['error'] = 'Invalid security token.';
        header('Location: exams.php');
        exit;
    }

    $name = trim($_POST['name'] ?? '');
    $academic_session = trim($_POST['academic_session'] ?? '');
    $exam_date = trim($_POST['exam_date'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $status = $_POST['status'] ?? 'draft';

    $allowed_statuses = [
        'draft',
        'published',
        'completed',
        'cancelled'
    ];

    if ($name === '' || $academic_session === '') {
        $_SESSION['error'] =
            'Exam name and academic session are required.';

        header('Location: exam-save.php' .
            ($id ? '?id=' . $id : ''));

        exit;
    }

    if (!in_array($status, $allowed_statuses, true)) {
        $status = 'draft';
    }

    try {

        if ($id > 0) {

            $stmt = $pdo->prepare("
                UPDATE exams
                SET
                    name = :name,
                    academic_session = :academic_session,
                    exam_date = :exam_date,
                    description = :description,
                    status = :status
                WHERE id = :id
            ");

            $stmt->execute([
                'name' => $name,
                'academic_session' => $academic_session,
                'exam_date' => $exam_date !== '' ? $exam_date : null,
                'description' => $description !== '' ? $description : null,
                'status' => $status,
                'id' => $id
            ]);

            $_SESSION['success'] = 'Exam updated successfully.';

        } else {

            $stmt = $pdo->prepare("
                INSERT INTO exams
                (
                    name,
                    academic_session,
                    exam_date,
                    description,
                    status
                )
                VALUES
                (
                    :name,
                    :academic_session,
                    :exam_date,
                    :description,
                    :status
                )
            ");

            $stmt->execute([
                'name' => $name,
                'academic_session' => $academic_session,
                'exam_date' => $exam_date !== '' ? $exam_date : null,
                'description' => $description !== '' ? $description : null,
                'status' => $status
            ]);

            $_SESSION['success'] = 'Exam created successfully.';
        }

        header('Location: exams.php');
        exit;

    } catch (Throwable $e) {

        error_log(
            'Exam save error: ' . $e->getMessage()
        );

        $_SESSION['error'] =
            'Unable to save the exam.';
    }
}

$page_title = $id ? 'Edit Exam' : 'Create Exam';

require_once __DIR__ . '/../../includes/header.php';
require_once __DIR__ . '/../../includes/navbar.php';
require_once __DIR__ . '/../../includes/admin-sidebar.php';
?>

<div class="container-fluid py-4">

    <div class="card shadow-sm">

        <div class="card-header">
            <h4 class="mb-0">
                <?= $id ? 'Edit Exam' : 'Create Exam' ?>
            </h4>
        </div>

        <div class="card-body">

            <form method="POST">

                <?= csrf_field() ?>

                <div class="row g-3">

                    <div class="col-md-6">

                        <label class="form-label">
                            Exam Name
                        </label>

                        <input
                            type="text"
                            name="name"
                            class="form-control"
                            required
                            value="<?= htmlspecialchars($exam['name']) ?>"
                            placeholder="First Terminal Examination">

                    </div>

                    <div class="col-md-6">

                        <label class="form-label">
                            Academic Session
                        </label>

                        <input
                            type="text"
                            name="academic_session"
                            class="form-control"
                            required
                            value="<?= htmlspecialchars(
                                $exam['academic_session']
                            ) ?>"
                            placeholder="2083/84">

                    </div>

                    <div class="col-md-6">

                        <label class="form-label">
                            Exam Date
                        </label>

                        <input
                            type="date"
                            name="exam_date"
                            class="form-control"
                            value="<?= htmlspecialchars(
                                $exam['exam_date'] ?? ''
                            ) ?>">

                    </div>

                    <div class="col-md-6">

                        <label class="form-label">
                            Status
                        </label>

                        <select
                            name="status"
                            class="form-select">

                            <?php foreach (
                                [
                                    'draft' => 'Draft',
                                    'published' => 'Published',
                                    'completed' => 'Completed',
                                    'cancelled' => 'Cancelled'
                                ] as $value => $label
                            ): ?>

                                <option
                                    value="<?= $value ?>"
                                    <?= $exam['status'] === $value
                                        ? 'selected'
                                        : '' ?>>

                                    <?= $label ?>

                                </option>

                            <?php endforeach; ?>

                        </select>

                    </div>

                    <div class="col-12">

                        <label class="form-label">
                            Description
                        </label>

                        <textarea
                            name="description"
                            class="form-control"
                            rows="4"><?= htmlspecialchars(
                                $exam['description'] ?? ''
                            ) ?></textarea>

                    </div>

                </div>

                <div class="mt-4">

                    <button class="btn btn-success">
                        <i class="fa-solid fa-save"></i>
                        Save Exam
                    </button>

                    <a
                        href="exams.php"
                        class="btn btn-secondary">
                        Cancel
                    </a>

                </div>

            </form>

        </div>

    </div>

</div>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>