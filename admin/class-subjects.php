<?php

require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/../config/config.php';

require_admin();


if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (!verify_csrf_token(
        $_POST['csrf_token'] ?? ''
    )) {

        $_SESSION['error'] =
            'Invalid security token.';

        header('Location: class-subjects.php');
        exit;
    }


    $classId =
        (int) ($_POST['class_id'] ?? 0);

    $subjectId =
        (int) ($_POST['subject_id'] ?? 0);


    if (
        $classId <= 0 ||
        $subjectId <= 0
    ) {

        $_SESSION['error'] =
            'Please select class and subject.';

        header('Location: class-subjects.php');
        exit;
    }


    try {

        $stmt = $pdo->prepare("
            INSERT INTO class_subjects
            (
                class_id,
                subject_id
            )

            VALUES
            (
                :class_id,
                :subject_id
            )
        ");

        $stmt->execute([

            ':class_id' =>
                $classId,

            ':subject_id' =>
                $subjectId

        ]);


        $_SESSION['success'] =
            'Subject assigned successfully.';

    } catch (Throwable $e) {

        if (
            $e instanceof PDOException
            &&
            $e->errorInfo[1] == 1062
        ) {

            $_SESSION['error'] =
                'This subject is already assigned to the class.';

        } else {

            error_log(
                'Class subject error: ' .
                $e->getMessage()
            );

            $_SESSION['error'] =
                'Unable to assign subject.';
        }
    }


    header('Location: class-subjects.php');
    exit;
}


$classes =
    $pdo->query("
        SELECT id, name, section

        FROM classes

        WHERE status = 'active'

        ORDER BY name, section
    ")->fetchAll();


$subjects =
    $pdo->query("
        SELECT id, name, code

        FROM subjects

        WHERE status = 'active'

        ORDER BY name
    ")->fetchAll();


$assignments =
    $pdo->query("
        SELECT

            cs.id,

            c.name AS class_name,
            c.section,

            s.name AS subject_name,
            s.code

        FROM class_subjects cs

        INNER JOIN classes c
            ON c.id = cs.class_id

        INNER JOIN subjects s
            ON s.id = cs.subject_id

        ORDER BY
            c.name,
            c.section,
            s.name
    ")->fetchAll();


$page_title =
    'Class Subjects';

$page_subtitle =
    'Assign subjects to classes';


require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/admin-sidebar.php';

?>

<div class="main-content">

<?php require_once __DIR__ . '/../includes/navbar.php'; ?>

<main class="page-content">

<?php require_once __DIR__ . '/../includes/alerts.php'; ?>


<div class="row g-4">


<div class="col-lg-4">

<div class="card">

<div class="card-header">
    Assign Subject
</div>

<div class="card-body">

<form method="POST">

<?= csrf_field() ?>


<div class="mb-3">

<label class="form-label">
    Class
</label>

<select
    name="class_id"
    class="form-select"
    required
>

<option value="">
    Select Class
</option>

<?php foreach ($classes as $class): ?>

<option value="<?= $class['id'] ?>">

<?= htmlspecialchars(
    $class['name']
) ?>

<?= $class['section']
    ? ' - ' .
      htmlspecialchars(
          $class['section']
      )
    : ''
?>

</option>

<?php endforeach; ?>

</select>

</div>


<div class="mb-3">

<label class="form-label">
    Subject
</label>

<select
    name="subject_id"
    class="form-select"
    required
>

<option value="">
    Select Subject
</option>

<?php foreach ($subjects as $subject): ?>

<option value="<?= $subject['id'] ?>">

<?= htmlspecialchars(
    $subject['name']
) ?>

<?php if ($subject['code']): ?>

(
<?= htmlspecialchars(
    $subject['code']
) ?>
)

<?php endif; ?>

</option>

<?php endforeach; ?>

</select>

</div>


<button
    type="submit"
    class="btn btn-success w-100"
>

<i class="fa-solid fa-link me-2"></i>

Assign Subject

</button>

</form>

</div>

</div>

</div>


<div class="col-lg-8">

<div class="card">

<div class="card-header">
    Assigned Subjects
</div>

<div class="table-responsive">

<table class="table align-middle">

<thead>

<tr>

<th>Class</th>
<th>Subject</th>

</tr>

</thead>

<tbody>

<?php foreach ($assignments as $item): ?>

<tr>

<td>

<?= htmlspecialchars(
    $item['class_name']
) ?>

<?php if ($item['section']): ?>

-
<?= htmlspecialchars(
    $item['section']
) ?>

<?php endif; ?>

</td>


<td>

<?= htmlspecialchars(
    $item['subject_name']
) ?>

<?php if ($item['code']): ?>

<small class="text-muted">

(
<?= htmlspecialchars(
    $item['code']
) ?>
)

</small>

<?php endif; ?>

</td>

</tr>

<?php endforeach; ?>

</tbody>

</table>

</div>

</div>

</div>

</div>

</main>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>

</div>