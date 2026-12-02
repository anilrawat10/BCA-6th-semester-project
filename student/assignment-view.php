<?php

require_once 'includes/auth.php';

require_student();

$student = current_student();

$student_id = (int)$student['id'];
$class_id = (int)$student['class_id'];

$assignment_id =
    filter_input(
        INPUT_GET,
        'id',
        FILTER_VALIDATE_INT
    );

if (!$assignment_id) {
    exit('Invalid assignment.');
}


$stmt = $pdo->prepare("
    SELECT
        a.*,
        s.name AS subject_name,

        sub.id AS submission_id,
        sub.submitted_at,
        sub.marks,
        sub.file_path,
        sub.remarks

    FROM assignments a

    INNER JOIN subjects s
        ON s.id = a.subject_id

    LEFT JOIN assignment_submissions sub
        ON sub.assignment_id = a.id
       AND sub.student_id = :student_id

    WHERE a.id = :assignment_id
      AND a.class_id = :class_id

    LIMIT 1
");

$stmt->execute([
    'student_id' => $student_id,
    'assignment_id' => $assignment_id,
    'class_id' => $class_id
]);

$assignment = $stmt->fetch();

if (!$assignment) {
    exit('Assignment not found.');
}


require_once '../includes/header.php';
require_once '../includes/navbar.php';
require_once '../includes/student-sidebar.php';

?>

<div class="main-content">

<div class="container-fluid py-4">

    <a href="assignments.php"
       class="btn btn-outline-secondary mb-3">

        <i class="fa-solid fa-arrow-left"></i>

        Back

    </a>


    <div class="card shadow-sm">

        <div class="card-body">

            <h2>
                <?= htmlspecialchars(
                    $assignment['title']
                ); ?>
            </h2>

            <p class="text-muted">

                Subject:
                <?= htmlspecialchars(
                    $assignment['subject_name']
                ); ?>

            </p>


            <hr>


            <h5>
                Description
            </h5>

            <p>

                <?= nl2br(
                    htmlspecialchars(
                        $assignment['description']
                    )
                ); ?>

            </p>


            <p>

                <strong>
                    Due Date:
                </strong>

                <?= htmlspecialchars(
                    $assignment['due_date']
                ); ?>

            </p>


            <?php if (
                $assignment['submission_id']
            ): ?>

                <div class="alert alert-success">

                    <i class="fa-solid fa-circle-check"></i>

                    Assignment submitted on

                    <?= htmlspecialchars(
                        $assignment['submitted_at']
                    ); ?>

                </div>


                <?php if (
                    $assignment['marks'] !== null
                ): ?>

                    <div class="alert alert-info">

                        Marks:
                        <strong>
                            <?= htmlspecialchars(
                                $assignment['marks']
                            ); ?>
                        </strong>

                    </div>

                <?php endif; ?>


            <?php else: ?>


                <?php

                $expired =
                    strtotime(
                        $assignment['due_date']
                    )
                    <
                    strtotime(
                        date('Y-m-d')
                    );

                ?>

                <?php if (!$expired): ?>

                    <a
                        href="assignment-submit.php?id=<?= (int)$assignment['id']; ?>"
                        class="btn btn-success"
                    >

                        <i class="fa-solid fa-upload"></i>

                        Submit Assignment

                    </a>

                <?php else: ?>

                    <div class="alert alert-danger">

                        Submission deadline has passed.

                    </div>

                <?php endif; ?>

            <?php endif; ?>

        </div>

    </div>

</div>

</div>

<?php require_once '../includes/footer.php'; ?>