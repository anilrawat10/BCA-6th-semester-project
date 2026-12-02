<?php

require_once 'includes/auth.php';

require_student();

$student_id = current_student_id();

if ($student_id <= 0) {
    exit('Student profile not found.');
}


$stmt = $pdo->prepare("
    SELECT
        r.id,
        r.exam_id,
        r.total_marks,
        r.obtained_marks,
        r.percentage,
        r.grade,
        r.result_status,

        e.name AS exam_name,
        e.academic_session

    FROM results r

    INNER JOIN exams e
        ON e.id = r.exam_id

    WHERE r.student_id = :student_id

    ORDER BY
        r.updated_at DESC
");

$stmt->execute([
    'student_id' => $student_id
]);

$results = $stmt->fetchAll();


require_once '../includes/header.php';
require_once '../includes/navbar.php';
require_once '../includes/student-sidebar.php';

?>

<div class="main-content">

<div class="container-fluid py-4">

    <div class="mb-4">

        <h2 class="fw-bold">
            My Results
        </h2>

        <p class="text-muted">
            View your examination results.
        </p>

    </div>


    <div class="card shadow-sm">

        <div class="table-responsive">

            <table class="table table-hover mb-0">

                <thead>

                    <tr>

                        <th>Exam</th>
                        <th>Session</th>
                        <th>Total</th>
                        <th>Obtained</th>
                        <th>Percentage</th>
                        <th>Grade</th>
                        <th>Status</th>
                        <th>Action</th>

                    </tr>

                </thead>

                <tbody>

                <?php if (!$results): ?>

                    <tr>

                        <td colspan="8"
                            class="text-center py-4">

                            No results available.

                        </td>

                    </tr>

                <?php else: ?>

                    <?php foreach ($results as $result): ?>

                        <tr>

                            <td>

                                <?= htmlspecialchars(
                                    $result['exam_name']
                                ); ?>

                            </td>

                            <td>

                                <?= htmlspecialchars(
                                    $result['academic_session']
                                ); ?>

                            </td>

                            <td>

                                <?= htmlspecialchars(
                                    $result['total_marks']
                                ); ?>

                            </td>

                            <td>

                                <?= htmlspecialchars(
                                    $result['obtained_marks']
                                ); ?>

                            </td>

                            <td>

                                <?= number_format(
                                    (float)$result['percentage'],
                                    2
                                ); ?>%

                            </td>

                            <td>

                                <strong>

                                    <?= htmlspecialchars(
                                        $result['grade']
                                    ); ?>

                                </strong>

                            </td>

                            <td>

                                <?php if (
                                    $result['result_status']
                                    === 'Pass'
                                ): ?>

                                    <span class="badge bg-success">
                                        Pass
                                    </span>

                                <?php else: ?>

                                    <span class="badge bg-danger">
                                        Fail
                                    </span>

                                <?php endif; ?>

                            </td>

                            <td>

                                <a
                                    href="result-view.php?id=<?= (int)$result['id']; ?>"
                                    class="btn btn-sm btn-outline-success"
                                >

                                    View

                                </a>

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