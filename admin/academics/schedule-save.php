<?php

require_once __DIR__ . '/../includes/auth.php';
require_admin();

require_once __DIR__ . '/../../config/config.php';

$id = (int)($_GET['id'] ?? 0);
$exam_id = (int)($_GET['exam_id'] ?? $_POST['exam_id'] ?? 0);

if ($exam_id <= 0) {
    header('Location: exams.php');
    exit;
}

$schedule = [
    'id' => 0,
    'exam_id' => $exam_id,
    'class_id' => '',
    'subject_id' => '',
    'exam_date' => '',
    'start_time' => '',
    'end_time' => '',
    'room' => '',
    'instructions' => ''
];

if ($id > 0) {

    $stmt = $pdo->prepare("
        SELECT *
        FROM exam_schedule
        WHERE id = :id
        LIMIT 1
    ");

    $stmt->execute(['id' => $id]);

    $existing = $stmt->fetch();

    if (!$existing) {
        $_SESSION['error'] = 'Schedule not found.';
        header('Location: exam-schedule.php?exam_id=' . $exam_id);
        exit;
    }

    $schedule = $existing;
}

$classes = $pdo->query("
    SELECT id, name
    FROM classes
    ORDER BY name
")->fetchAll();

$subjects = $pdo->query("
    SELECT id, name
    FROM subjects
    ORDER BY name
")->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (!verify_csrf_token($_POST['csrf_token'] ?? '')) {
        $_SESSION['error'] = 'Invalid security token.';
        header('Location: schedule-save.php?exam_id=' . $exam_id);
        exit;
    }

    $class_id = (int)($_POST['class_id'] ?? 0);
    $subject_id = (int)($_POST['subject_id'] ?? 0);
    $exam_date = trim($_POST['exam_date'] ?? '');
    $start_time = trim($_POST['start_time'] ?? '');
    $end_time = trim($_POST['end_time'] ?? '');
    $room = trim($_POST['room'] ?? '');
    $instructions = trim($_POST['instructions'] ?? '');

    if (
        $class_id <= 0 ||
        $subject_id <= 0 ||
        $exam_date === '' ||
        $start_time === '' ||
        $end_time === ''
    ) {
        $_SESSION['error'] =
            'Please fill all required fields.';

        header(
            'Location: schedule-save.php?exam_id=' .
            $exam_id .
            ($id ? '&id=' . $id : '')
        );

        exit;
    }

    if ($start_time >= $end_time) {
        $_SESSION['error'] =
            'End time must be after start time.';

        header(
            'Location: schedule-save.php?exam_id=' .
            $exam_id .
            ($id ? '&id=' . $id : '')
        );

        exit;
    }

    try {

        if ($id > 0) {

            $stmt = $pdo->prepare("
                UPDATE exam_schedule
                SET
                    class_id = :class_id,
                    subject_id = :subject_id,
                    exam_date = :exam_date,
                    start_time = :start_time,
                    end_time = :end_time,
                    room = :room,
                    instructions = :instructions
                WHERE id = :id
            ");

            $stmt->execute([
                'class_id' => $class_id,
                'subject_id' => $subject_id,
                'exam_date' => $exam_date,
                'start_time' => $start_time,
                'end_time' => $end_time,
                'room' => $room ?: null,
                'instructions' => $instructions ?: null,
                'id' => $id
            ]);

            $_SESSION['success'] =
                'Exam schedule updated.';

        } else {

            $stmt = $pdo->prepare("
                INSERT INTO exam_schedule
                (
                    exam_id,
                    class_id,
                    subject_id,
                    exam_date,
                    start_time,
                    end_time,
                    room,
                    instructions
                )
                VALUES
                (
                    :exam_id,
                    :class_id,
                    :subject_id,
                    :exam_date,
                    :start_time,
                    :end_time,
                    :room,
                    :instructions
                )
            ");

            $stmt->execute([
                'exam_id' => $exam_id,
                'class_id' => $class_id,
                'subject_id' => $subject_id,
                'exam_date' => $exam_date,
                'start_time' => $start_time,
                'end_time' => $end_time,
                'room' => $room ?: null,
                'instructions' => $instructions ?: null
            ]);

            $_SESSION['success'] =
                'Exam schedule added.';
        }

        header(
            'Location: exam-schedule.php?exam_id=' .
            $exam_id
        );

        exit;

    } catch (Throwable $e) {

        error_log(
            'Schedule save error: ' .
            $e->getMessage()
        );

        $_SESSION['error'] =
            'Unable to save schedule.';
    }
}

$page_title = 'Exam Schedule';

require_once __DIR__ . '/../../includes/header.php';
require_once __DIR__ . '/../../includes/navbar.php';
require_once __DIR__ . '/../../includes/admin-sidebar.php';
?>

<div class="container-fluid py-4">

    <div class="card shadow-sm">

        <div class="card-header">
            <h4>
                <?= $id ? 'Edit Schedule' : 'Add Schedule' ?>
            </h4>
        </div>

        <div class="card-body">

            <form method="POST">

                <?= csrf_field() ?>

                <input
                    type="hidden"
                    name="exam_id"
                    value="<?= $exam_id ?>">

                <div class="row g-3">

                    <div class="col-md-6">

                        <label class="form-label">
                            Class
                        </label>

                        <select
                            name="class_id"
                            class="form-select"
                            required>

                            <option value="">
                                Select Class
                            </option>

                            <?php foreach ($classes as $class): ?>

                                <option
                                    value="<?= (int)$class['id'] ?>"
                                    <?= (int)$schedule['class_id']
                                        === (int)$class['id']
                                        ? 'selected'
                                        : '' ?>>

                                    <?= htmlspecialchars(
                                        $class['name']
                                    ) ?>

                                </option>

                            <?php endforeach; ?>

                        </select>

                    </div>

                    <div class="col-md-6">

                        <label class="form-label">
                            Subject
                        </label>

                        <select
                            name="subject_id"
                            class="form-select"
                            required>

                            <option value="">
                                Select Subject
                            </option>

                            <?php foreach ($subjects as $subject): ?>

                                <option
                                    value="<?= (int)$subject['id'] ?>"
                                    <?= (int)$schedule['subject_id']
                                        === (int)$subject['id']
                                        ? 'selected'
                                        : '' ?>>

                                    <?= htmlspecialchars(
                                        $subject['name']
                                    ) ?>

                                </option>

                            <?php endforeach; ?>

                        </select>

                    </div>

                    <div class="col-md-4">

                        <label class="form-label">
                            Exam Date
                        </label>

                        <input
                            type="date"
                            name="exam_date"
                            class="form-control"
                            required
                            value="<?= htmlspecialchars(
                                $schedule['exam_date']
                            ) ?>">

                    </div>

                    <div class="col-md-4">

                        <label class="form-label">
                            Start Time
                        </label>

                        <input
                            type="time"
                            name="start_time"
                            class="form-control"
                            required
                            value="<?= htmlspecialchars(
                                substr(
                                    $schedule['start_time'],
                                    0,
                                    5
                                )
                            ) ?>">

                    </div>

                    <div class="col-md-4">

                        <label class="form-label">
                            End Time
                        </label>

                        <input
                            type="time"
                            name="end_time"
                            class="form-control"
                            required
                            value="<?= htmlspecialchars(
                                substr(
                                    $schedule['end_time'],
                                    0,
                                    5
                                )
                            ) ?>">

                    </div>

                    <div class="col-md-6">

                        <label class="form-label">
                            Room
                        </label>

                        <input
                            type="text"
                            name="room"
                            class="form-control"
                            value="<?= htmlspecialchars(
                                $schedule['room'] ?? ''
                            ) ?>"
                            placeholder="Room 101">

                    </div>

                    <div class="col-md-6">

                        <label class="form-label">
                            Instructions
                        </label>

                        <input
                            type="text"
                            name="instructions"
                            class="form-control"
                            value="<?= htmlspecialchars(
                                $schedule['instructions'] ?? ''
                            ) ?>">

                    </div>

                </div>

                <div class="mt-4">

                    <button class="btn btn-success">
                        Save Schedule
                    </button>

                    <a
                        href="exam-schedule.php?exam_id=<?= $exam_id ?>"
                        class="btn btn-secondary">
                        Cancel
                    </a>

                </div>

            </form>

        </div>

    </div>

</div>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>