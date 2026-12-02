<?php

require_once __DIR__ . '/../includes/auth.php';
require_admin();

require_once __DIR__ . '/../../config/config.php';

$exam_id = (int)($_GET['exam_id'] ?? 0);
$class_id = (int)($_GET['class_id'] ?? 0);
$subject_id = (int)($_GET['subject_id'] ?? 0);

$exams = $pdo->query("
    SELECT id, name, academic_session
    FROM exams
    WHERE status != 'cancelled'
    ORDER BY id DESC
")->fetchAll();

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

$students = [];
$existing_marks = [];

if ($exam_id && $class_id && $subject_id) {

    $stmt = $pdo->prepare("
        SELECT
            st.id,
            st.student_id,
            st.name,
            st.admission_no
        FROM students st
        WHERE st.class_id = :class_id
          AND st.status = 'active'
        ORDER BY st.name
    ");

    $stmt->execute([
        'class_id' => $class_id
    ]);

    $students = $stmt->fetchAll();

    $stmt = $pdo->prepare("
        SELECT
            student_id,
            marks_obtained,
            max_marks,
            remarks
        FROM marks
        WHERE exam_id = :exam_id
          AND subject_id = :subject_id
    ");

    $stmt->execute([
        'exam_id' => $exam_id,
        'subject_id' => $subject_id
    ]);

    foreach ($stmt->fetchAll() as $mark) {
        $existing_marks[$mark['student_id']] = $mark;
    }
}

$page_title = 'Marks Entry';

require_once __DIR__ . '/../../includes/header.php';
require_once __DIR__ . '/../../includes/navbar.php';
require_once __DIR__ . '/../../includes/admin-sidebar.php';
?>

<div class="container-fluid py-4">

    <div class="mb-4">

        <h2>Marks Entry</h2>

        <p class="text-muted">
            Enter examination marks for students.
        </p>

    </div>

    <div class="card shadow-sm mb-4">

        <div class="card-body">

            <form method="GET">

                <div class="row g-3">

                    <div class="col-md-4">

                        <label class="form-label">
                            Exam
                        </label>

                        <select
                            name="exam_id"
                            class="form-select"
                            required>

                            <option value="">
                                Select Exam
                            </option>

                            <?php foreach ($exams as $exam): ?>

                                <option
                                    value="<?= (int)$exam['id'] ?>"
                                    <?= $exam_id === (int)$exam['id']
                                        ? 'selected'
                                        : '' ?>>

                                    <?= htmlspecialchars(
                                        $exam['name']
                                    ) ?>
                                    -
                                    <?= htmlspecialchars(
                                        $exam['academic_session']
                                    ) ?>

                                </option>

                            <?php endforeach; ?>

                        </select>

                    </div>

                    <div class="col-md-4">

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
                                    <?= $class_id === (int)$class['id']
                                        ? 'selected'
                                        : '' ?>>

                                    <?= htmlspecialchars(
                                        $class['name']
                                    ) ?>

                                </option>

                            <?php endforeach; ?>

                        </select>

                    </div>

                    <div class="col-md-4">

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
                                    <?= $subject_id === (int)$subject['id']
                                        ? 'selected'
                                        : '' ?>>

                                    <?= htmlspecialchars(
                                        $subject['name']
                                    ) ?>

                                </option>

                            <?php endforeach; ?>

                        </select>

                    </div>

                </div>

                <button class="btn btn-primary mt-3">
                    <i class="fa-solid fa-search"></i>
                    Load Students
                </button>

            </form>

        </div>

    </div>


    <?php if ($exam_id && $class_id && $subject_id): ?>

        <div class="card shadow-sm">

            <div class="card-body">

                <form
                    method="POST"
                    action="marks-save.php">

                    <?= csrf_field() ?>

                    <input
                        type="hidden"
                        name="exam_id"
                        value="<?= $exam_id ?>">

                    <input
                        type="hidden"
                        name="class_id"
                        value="<?= $class_id ?>">

                    <input
                        type="hidden"
                        name="subject_id"
                        value="<?= $subject_id ?>">

                    <div class="table-responsive">

                        <table class="table table-bordered">

                            <thead>

                            <tr>
                                <th>#</th>
                                <th>Student ID</th>
                                <th>Student Name</th>
                                <th>Max Marks</th>
                                <th>Obtained</th>
                                <th>Remarks</th>
                            </tr>

                            </thead>

                            <tbody>

                            <?php foreach ($students as $index => $student): ?>

                                <?php
                                $old =
                                    $existing_marks[$student['id']]
                                    ?? null;
                                ?>

                                <tr>

                                    <td>
                                        <?= $index + 1 ?>
                                    </td>

                                    <td>
                                        <?= htmlspecialchars(
                                            $student['student_id']
                                        ) ?>
                                    </td>

                                    <td>
                                        <?= htmlspecialchars(
                                            $student['name']
                                        ) ?>
                                    </td>

                                    <td style="width:130px">

                                        <input
                                            type="number"
                                            step="0.01"
                                            min="1"
                                            name="max_marks[<?= (int)$student['id'] ?>]"
                                            class="form-control"
                                            value="<?= htmlspecialchars(
                                                $old['max_marks'] ?? '100'
                                            ) ?>"
                                            required>

                                    </td>

                                    <td style="width:150px">

                                        <input
                                            type="number"
                                            step="0.01"
                                            min="0"
                                            name="marks[<?= (int)$student['id'] ?>]"
                                            class="form-control"
                                            value="<?= htmlspecialchars(
                                                $old['marks_obtained'] ?? ''
                                            ) ?>"
                                            placeholder="0">

                                    </td>

                                    <td>

                                        <input
                                            type="text"
                                            name="remarks[<?= (int)$student['id'] ?>]"
                                            class="form-control"
                                            value="<?= htmlspecialchars(
                                                $old['remarks'] ?? ''
                                            ) ?>">

                                    </td>

                                </tr>

                            <?php endforeach; ?>

                            <?php if (!$students): ?>

                                <tr>

                                    <td
                                        colspan="6"
                                        class="text-center text-muted">

                                        No active students found
                                        in this class.

                                    </td>

                                </tr>

                            <?php endif; ?>

                            </tbody>

                        </table>

                    </div>

                    <?php if ($students): ?>

                        <button class="btn btn-success">
                            <i class="fa-solid fa-save"></i>
                            Save Marks
                        </button>

                    <?php endif; ?>

                </form>

            </div>

        </div>

    <?php endif; ?>

</div>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>