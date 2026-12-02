<?php

require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/../config/config.php';

require_admin();


$classId =
    (int) ($_GET['class_id'] ?? 0);

$subjectId =
    (int) ($_GET['subject_id'] ?? 0);

$attendanceDate =
    $_GET['attendance_date']
    ?? date('Y-m-d');


if (
    $classId <= 0 ||
    $subjectId <= 0
) {

    $_SESSION['error'] =
        'Invalid attendance selection.';

    header('Location: attendance.php');
    exit;
}


/*
|--------------------------------------------------------------------------
| Class
|--------------------------------------------------------------------------
*/

$stmt = $pdo->prepare("
    SELECT *

    FROM classes

    WHERE id = :id

    LIMIT 1
");

$stmt->execute([
    ':id' => $classId
]);

$class =
    $stmt->fetch();


/*
|--------------------------------------------------------------------------
| Subject
|--------------------------------------------------------------------------
*/

$stmt = $pdo->prepare("
    SELECT *

    FROM subjects

    WHERE id = :id

    LIMIT 1
");

$stmt->execute([
    ':id' => $subjectId
]);

$subject =
    $stmt->fetch();


if (
    !$class ||
    !$subject
) {

    $_SESSION['error'] =
        'Class or subject not found.';

    header('Location: attendance.php');
    exit;
}


/*
|--------------------------------------------------------------------------
| Students
|--------------------------------------------------------------------------
*/

$stmt = $pdo->prepare("
    SELECT

        id,
        student_id,
        name,
        admission_no

    FROM students

    WHERE class_id = :class_id

    AND status = 'active'

    ORDER BY name ASC
");

$stmt->execute([
    ':class_id' => $classId
]);

$students =
    $stmt->fetchAll();


$page_title =
    'Mark Attendance';

$page_subtitle =
    $class['name'] .
    ' - ' .
    $subject['name'];


require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/admin-sidebar.php';

?>

<div class="main-content">

<?php require_once __DIR__ . '/../includes/navbar.php'; ?>

<main class="page-content">

<?php require_once __DIR__ . '/../includes/alerts.php'; ?>


<div class="card">

<div class="card-header">

<div class="d-flex justify-content-between">

<div>

<strong>
    <?= htmlspecialchars(
        $class['name']
    ) ?>
</strong>

-

<?= htmlspecialchars(
    $subject['name']
) ?>

</div>


<div>

<?= htmlspecialchars(
    date(
        'd M Y',
        strtotime(
            $attendanceDate
        )
    )
) ?>

</div>

</div>

</div>


<div class="card-body">


<form
    method="POST"
    action="attendance-save.php"
>

<?= csrf_field() ?>


<input
    type="hidden"
    name="class_id"
    value="<?= $classId ?>"
>

<input
    type="hidden"
    name="subject_id"
    value="<?= $subjectId ?>"
>

<input
    type="hidden"
    name="attendance_date"
    value="<?= htmlspecialchars(
        $attendanceDate
    ) ?>"
>


<div class="d-flex gap-2 mb-3">

<button
    type="button"
    class="btn btn-outline-success btn-sm"
    onclick="markAll('present')"
>
    All Present
</button>

<button
    type="button"
    class="btn btn-outline-danger btn-sm"
    onclick="markAll('absent')"
>
    All Absent
</button>

</div>


<div class="table-responsive">

<table class="table align-middle">

<thead>

<tr>

<th>#</th>
<th>Student</th>
<th>Admission No.</th>
<th width="300">Attendance</th>

</tr>

</thead>


<tbody>

<?php foreach (
    $students
    as $index => $student
): ?>

<tr>

<td>
    <?= $index + 1 ?>
</td>


<td>

<div class="fw-semibold">

<?= htmlspecialchars(
    $student['name']
) ?>

</div>

<small class="text-muted">

<?= htmlspecialchars(
    $student['student_id']
) ?>

</small>

</td>


<td>

<?= htmlspecialchars(
    $student['admission_no']
    ?? '-'
) ?>

</td>


<td>

<div class="btn-group">

<?php foreach (
    [
        'present' => 'Present',
        'absent' => 'Absent',
        'late' => 'Late',
        'leave' => 'Leave'
    ]
    as $value => $label
): ?>

<input
    type="radio"
    class="btn-check attendance-radio"
    name="status[<?= $student['id'] ?>]"
    id="<?= $value ?>_<?= $student['id'] ?>"
    value="<?= $value ?>"
    <?= $value === 'present'
        ? 'checked'
        : ''
    ?>
>

<label
    class="btn btn-outline-secondary"
    for="<?= $value ?>_<?= $student['id'] ?>"
>

<?= $label ?>

</label>

<?php endforeach; ?>

</div>

</td>

</tr>

<?php endforeach; ?>

</tbody>

</table>

</div>


<?php if (empty($students)): ?>

<div class="alert alert-warning">

No active students found in this class.

</div>

<?php else: ?>

<button
    type="submit"
    class="btn btn-success"
>

<i class="fa-solid fa-save me-2"></i>

Save Attendance

</button>

<?php endif; ?>


</form>

</div>

</div>

</main>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>

</div>


<script>

function markAll(status) {

    const radios =
        document.querySelectorAll(
            'input.attendance-radio'
        );

    radios.forEach(function (radio) {

        if (radio.value === status) {

            radio.checked = true;

        }

    });

}

</script>