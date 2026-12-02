<?php

require_once 'includes/auth.php';

require_student();

$student_id = current_student_id();

$result_id =
    filter_input(
        INPUT_GET,
        'id',
        FILTER_VALIDATE_INT
    );

if (!$result_id) {
    exit('Invalid result.');
}


/*
|--------------------------------------------------------------------------
| Result
|--------------------------------------------------------------------------
*/

$stmt = $pdo->prepare("
    SELECT
        r.*,
        e.name AS exam_name,
        e.academic_session

    FROM results r

    INNER JOIN exams e
        ON e.id = r.exam_id

    WHERE r.id = :result_id
      AND r.student_id = :student_id

    LIMIT 1
");

$stmt->execute([
    'result_id' => $result_id,
    'student_id' => $student_id
]);

$result = $stmt->fetch();


if (!$result) {
    exit('Result not found.');
}


/*
|--------------------------------------------------------------------------
| Subject Marks
|--------------------------------------------------------------------------
*/

$stmt = $pdo->prepare("
    SELECT
        m.marks_obtained,
        m.max_marks,
        s.name AS subject_name

    FROM marks m

    INNER JOIN subjects s
        ON s.id = m.subject_id

    WHERE m.exam_id = :exam_id
      AND m.student_id = :student_id

    ORDER BY s.name ASC
");

$stmt->execute([
    'exam_id' => $result['exam_id'],
    'student_id' => $student_id
]);

$marks = $stmt->fetchAll();


require_once '../includes/header.php';
require_once '../includes/navbar.php';
require_once '../includes/student-sidebar.php';

?>

<div class="main-content">

<div class="container-fluid py-4">


    <a href="results.php"
       class="btn btn-outline-secondary mb-3">

        <i class="fa-solid fa-arrow-left"></i>

        Back to Results

    </a>


    <div class="card shadow-sm mb-4">

        <div class="card-body">

            <h2>

                <?= htmlspecialchars(
                    $result['exam_name']
                ); ?>

            </h2>

            <p class="text-muted">

                Academic Session:

                <?= htmlspecialchars(
                    $result['academic_session']
                ); ?>

            </p>


            <div class="row g-3 mt-2">

                <div class="col-md-3">

                    <div class="academic-summary-card">

                        <span>Total Marks</span>

                        <h4>

                            <?= htmlspecialchars(
                                $result['total_marks']
                            ); ?>

                        </h4>

                    </div>

                </div>


                <div class="col-md-3">

                    <div class="academic-summary-card">

                        <span>Obtained</span>

                        <h4>

                            <?= htmlspecialchars(
                                $result['obtained_marks']
                            ); ?>

                        </h4>

                    </div>

                </div>


                <div class="col-md-3">

                    <div class="academic-summary-card">

                        <span>Percentage</span>

                        <h4>

                            <?= number_format(
                                (float)$result['percentage'],
                                2
                            ); ?>%

                        </h4>

                    </div>

                </div>


                <div class="col-md-3">

                    <div class="academic-summary-card">

                        <span>Grade</span>

                        <h4>

                            <?= htmlspecialchars(
                                $result['grade']
                            ); ?>

                        </h4>

                    </div>

                </div>

            </div>

        </div>

    </div>


    <div class="card shadow-sm">

        <div class="card-header">

            <h5 class="mb-0">
                Subject-wise Marks
            </h5>

        </div>

        <div class="table-responsive">

            <table class="table table-hover mb-0">

                <thead>

                    <tr>

                        <th>#</th>
                        <th>Subject</th>
                        <th>Obtained</th>
                        <th>Maximum</th>
                        <th>Percentage</th>

                    </tr>

                </thead>

                <tbody>

                <?php foreach ($marks as $index => $mark): ?>

                    <?php

                    $max =
                        (float)$mark['max_marks'];

                    $obtained =
                        (float)$mark['marks_obtained'];

                    $subject_percentage =
                        $max > 0
                            ? ($obtained / $max) * 100
                            : 0;

                    ?>

                    <tr>

                        <td>
                            <?= $index + 1; ?>
                        </td>

                        <td>

                            <?= htmlspecialchars(
                                $mark['subject_name']
                            ); ?>

                        </td>

                        <td>
                            <?= $obtained; ?>
                        </td>

                        <td>
                            <?= $max; ?>
                        </td>

                        <td>

                            <?= number_format(
                                $subject_percentage,
                                2
                            ); ?>%

                        </td>

                    </tr>

                <?php endforeach; ?>

                </tbody>

            </table>

        </div>

    </div>

</div>

</div>

<?php require_once '../includes/footer.php'; ?>