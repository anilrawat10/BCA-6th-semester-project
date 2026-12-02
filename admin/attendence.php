<?php

require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/../config/config.php';

require_admin();


$classes =
    $pdo->query("
        SELECT
            id,
            name,
            section

        FROM classes

        WHERE status = 'active'

        ORDER BY name, section
    ")->fetchAll();


$subjects =
    $pdo->query("
        SELECT
            id,
            name,
            code

        FROM subjects

        WHERE status = 'active'

        ORDER BY name
    ")->fetchAll();


$page_title =
    'Attendance';

$page_subtitle =
    'Mark and manage student attendance';


require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/admin-sidebar.php';

?>

<div class="main-content">

<?php require_once __DIR__ . '/../includes/navbar.php'; ?>

<main class="page-content">

<?php require_once __DIR__ . '/../includes/alerts.php'; ?>


<div class="card">

<div class="card-header">

<i class="fa-solid fa-calendar-check me-2"></i>

Mark Attendance

</div>


<div class="card-body">

<form
    method="GET"
    action="attendance-mark.php"
>

<div class="row g-3">


<div class="col-md-4">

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


<div class="col-md-4">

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

</option>

<?php endforeach; ?>

</select>

</div>


<div class="col-md-3">

<label class="form-label">
    Date
</label>

<input
    type="date"
    name="attendance_date"
    class="form-control"
    value="<?= date('Y-m-d') ?>"
    required
>

</div>


<div class="col-md-1">

<label class="form-label">
    &nbsp;
</label>

<button
    type="submit"
    class="btn btn-success w-100"
    title="Continue"
>

<i class="fa-solid fa-arrow-right"></i>

</button>

</div>

</div>

</form>

</div>

</div>


<div class="card mt-4">

<div class="card-body">

<h5>
    Attendance Instructions
</h5>

<ul class="mb-0">

<li>
    Select the class.
</li>

<li>
    Select the subject.
</li>

<li>
    Select attendance date.
</li>

<li>
    Mark each student as Present, Absent, Late, or Leave.
</li>

<li>
    Save attendance.
</li>

</ul>

</div>

</div>

</main>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>

</div>