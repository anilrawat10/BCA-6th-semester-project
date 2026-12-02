<?php

require_once __DIR__ . '/../includes/auth.php';
require_admin();

require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/exam-functions.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: marks-entry.php');
    exit;
}

if (!verify_csrf_token($_POST['csrf_token'] ?? '')) {
    $_SESSION['error'] = 'Invalid security token.';
    header('Location: marks-entry.php');
    exit;
}

$exam_id = (int)($_POST['exam_id'] ?? 0);
$class_id = (int)($_POST['class_id'] ?? 0);
$subject_id = (int)($_POST['subject_id'] ?? 0);

$marks = $_POST['marks'] ?? [];
$max_marks = $_POST['max_marks'] ?? [];
$remarks = $_POST['remarks'] ?? [];

if (!$exam_id || !$class_id || !$subject_id) {
    $_SESSION['error'] = 'Invalid examination data.';
    header('Location: marks-entry.php');
    exit;
}

try {

    $pdo->beginTransaction();

    /*
     * Verify the exam.
     */
    $stmt = $pdo->prepare("
        SELECT id
        FROM exams
        WHERE id = :id
        LIMIT 1
    ");

    $stmt->execute([
        'id' => $exam_id
    ]);

    if (!$stmt->fetch()) {
        throw new RuntimeException('Exam not found.');
    }


    /*
     * Verify subject.
     */
    $stmt = $pdo->prepare("
        SELECT id
        FROM subjects
        WHERE id = :id
        LIMIT 1
    ");

    $stmt->execute([
        'id' => $subject_id
    ]);

    if (!$stmt->fetch()) {
        throw new RuntimeException('Subject not found.');
    }


    /*
     * Verify students belong to selected class.
     */
    $stmt = $pdo->prepare("
        SELECT id
        FROM students
        WHERE class_id = :class_id
          AND status = 'active'
    ");

    $stmt->execute([
        'class_id' => $class_id
    ]);

    $valid_students = [];

    foreach ($stmt->fetchAll() as $student) {
        $valid_students[(int)$student['id']] = true;
    }


    /*
     * Save marks.
     */
    $upsert = $pdo->prepare("
        INSERT INTO marks
        (
            exam_id,
            student_id,
            subject_id,
            marks_obtained,
            max_marks,
            remarks
        )
        VALUES
        (
            :exam_id,
            :student_id,
            :subject_id,
            :marks_obtained,
            :max_marks,
            :remarks
        )
        ON DUPLICATE KEY UPDATE
            marks_obtained = VALUES(marks_obtained),
            max_marks = VALUES(max_marks),
            remarks = VALUES(remarks)
    ");

    foreach ($valid_students as $student_id => $_) {

        if (!array_key_exists($student_id, $marks)) {
            continue;
        }

        $max = (float)($max_marks[$student_id] ?? 100);
        $obtained = (float)($marks[$student_id] ?? 0);

        if ($max <= 0) {
            throw new RuntimeException(
                'Maximum marks must be greater than zero.'
            );
        }

        if ($obtained < 0 || $obtained > $max) {
            throw new RuntimeException(
                'Invalid marks for student ID ' . $student_id
            );
        }

        $remark =
            trim($remarks[$student_id] ?? '');

        $upsert->execute([
            'exam_id' => $exam_id,
            'student_id' => $student_id,
            'subject_id' => $subject_id,
            'marks_obtained' => $obtained,
            'max_marks' => $max,
            'remarks' => $remark ?: null
        ]);
    }


    /*
     * Generate result for every student
     * who has marks in this examination.
     */
    $studentStmt = $pdo->prepare("
        SELECT DISTINCT student_id
        FROM marks
        WHERE exam_id = :exam_id
    ");

    $studentStmt->execute([
        'exam_id' => $exam_id
    ]);

    $resultUpsert = $pdo->prepare("
        INSERT INTO results
        (
            exam_id,
            student_id,
            total_marks,
            obtained_marks,
            percentage,
            grade,
            result_status
        )
        VALUES
        (
            :exam_id,
            :student_id,
            :total_marks,
            :obtained_marks,
            :percentage,
            :grade,
            :result_status
        )
        ON DUPLICATE KEY UPDATE
            total_marks = VALUES(total_marks),
            obtained_marks = VALUES(obtained_marks),
            percentage = VALUES(percentage),
            grade = VALUES(grade),
            result_status = VALUES(result_status)
    ");

    $markStmt = $pdo->prepare("
        SELECT
            marks_obtained,
            max_marks
        FROM marks
        WHERE exam_id = :exam_id
          AND student_id = :student_id
    ");

    foreach ($studentStmt->fetchAll() as $row) {

        $student_id = (int)$row['student_id'];

        $markStmt->execute([
            'exam_id' => $exam_id,
            'student_id' => $student_id
        ]);

        $student_marks = $markStmt->fetchAll();

        $result = calculate_result($student_marks);

        $resultUpsert->execute([
            'exam_id' => $exam_id,
            'student_id' => $student_id,
            'total_marks' => $result['total_marks'],
            'obtained_marks' => $result['obtained_marks'],
            'percentage' => $result['percentage'],
            'grade' => $result['grade'],
            'result_status' => $result['result_status']
        ]);
    }

    $pdo->commit();

    $_SESSION['success'] =
        'Marks saved and results calculated successfully.';

} catch (Throwable $e) {

    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }

    error_log(
        'Marks save error: ' .
        $e->getMessage()
    );

    $_SESSION['error'] =
        'Unable to save marks. Please check the entered values.';
}

header(
    'Location: marks-entry.php?' .
    http_build_query([
        'exam_id' => $exam_id,
        'class_id' => $class_id,
        'subject_id' => $subject_id
    ])
);

exit;