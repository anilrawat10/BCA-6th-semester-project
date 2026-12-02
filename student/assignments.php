<?php

require_once 'includes/auth.php';

require_student();

$student = current_student();

if (!$student) {
    exit('Student profile not found.');
}

$student_id = (int)$student['id'];
$class_id = (int)$student['class_id'];


$stmt = $pdo->prepare("
    SELECT
        a.id,
        a.title,
        a.description,
        a.due_date,
        a.created_at,

        s.name AS subject_name,

        sub.id AS submission_id,
        sub.submitted_at,
        sub.marks

    FROM assignments a

    INNER JOIN subjects s
        ON s.id = a.subject_id

    LEFT JOIN assignment_submissions sub
        ON sub.assignment_id = a.id
       AND sub.student_id = :student_id

    WHERE a.class_id = :class_id

    ORDER BY a.due_date DESC
");

$stmt->execute([
    'student_id' => $student_id,
    'class_id' => $class_id
]);

$assignments = $stmt->fetchAll();


require_once '../includes/header.php';
require_once '../includes/navbar.php';
require_once '../includes/student-sidebar.php';

?>

<div class="main-content">

<div class="container-fluid py-4">

    <div class="mb-4">

        <h2 class="fw-bold">
            Assignments
        </h2>

        <p class="text-muted">
            View and submit your class assignments.
        </p>

    </div>


    <div class="row g-4">

        <?php if (!$assignments): ?>

            <div class="col-12">

                <div class="card shadow-sm">

                    <div class="card-body text-center py-5">

                        <i class="fa-solid fa-book-open fa-2x mb-3"></i>

                        <h5>
                            No assignments available
                        </h5>

                    </div>

                </div>

            </div>

        <?php else: ?>

            <?php foreach ($assignments as $assignment): ?>

                <?php

                $is_submitted =
                    !empty($assignment['submission_id']);

                $is_overdue =
                    !$is_submitted &&
                    strtotime($assignment['due_date'])
                    < strtotime(date('Y-m-d'));

                ?>

                <div class="col-lg-6">

                    <div class="card shadow-sm h-100">

                        <div class="card-body">

                            <div class="d-flex
                                        justify-content-between
                                        align-items-start">

                                <div>

                                    <h5>

                                        <?= htmlspecialchars(
                                            $assignment['title']
                                        ); ?>

                                    </h5>

                                    <span class="text-muted">

                                        <?= htmlspecialchars(
                                            $assignment['subject_name']
                                        ); ?>

                                    </span>

                                </div>


                                <?php if ($is_submitted): ?>

                                    <span class="badge bg-success">
                                        Submitted
                                    </span>

                                <?php elseif ($is_overdue): ?>

                                    <span class="badge bg-danger">
                                        Overdue
                                    </span>

                                <?php else: ?>

                                    <span class="badge bg-warning text-dark">
                                        Pending
                                    </span>

                                <?php endif; ?>

                            </div>


                            <p class="mt-3">

                                <?= nl2br(
                                    htmlspecialchars(
                                        $assignment['description']
                                    )
                                ); ?>

                            </p>


                            <p class="text-muted">

                                <strong>
                                    Due:
                                </strong>

                                <?= htmlspecialchars(
                                    $assignment['due_date']
                                ); ?>

                            </p>


                            <a
                                href="assignment-view.php?id=<?= (int)$assignment['id']; ?>"
                                class="btn btn-outline-success"
                            >

                                View Assignment

                            </a>

                        </div>

                    </div>

                </div>

            <?php endforeach; ?>

        <?php endif; ?>

    </div>

</div>

</div>

<?php require_once '../includes/footer.php'; ?>