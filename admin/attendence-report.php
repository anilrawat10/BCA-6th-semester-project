<?php

require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/../config/config.php';

require_admin();

require_once
    __DIR__ .
    '/../includes/attendance-functions.php';


$classId =
    (int) ($_GET['class_id'] ?? 0);

$fromDate =
    $_GET['from_date']
    ?? date(
        'Y-m-01'
    );

$toDate =
    $_GET['to_date']
    ?? date('Y-m-d');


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


$report = [];


if ($classId > 0) {

    $stmt = $pdo->prepare("
        SELECT

            s.id,
            s.student_id,
            s.name,
            s.admission_no,

            COUNT(
                ad.id
            ) AS total_classes,

            SUM(
                CASE
                    WHEN ad.status IN
                        ('present', 'late')
                    THEN 1
                    ELSE 0
                END
            ) AS attended_classes,

            SUM(
                CASE
                    WHEN ad.status = 'absent'
                    THEN 1
                    ELSE 0
                END
            ) AS absent_classes,

            SUM(
                CASE
                    WHEN ad.status = 'late'
                    THEN 1
                    ELSE 0
                END
            ) AS late_classes,

            SUM(
                CASE
                    WHEN ad.status = 'leave'
                    THEN 1
                    ELSE 0
                END
            ) AS leave_classes

        FROM students s

        LEFT JOIN attendance_details ad
            ON ad.student_id = s.id

        LEFT JOIN attendance a
            ON a.id = ad.attendance_id

            AND a.class_id = :class_id

            AND a.attendance_date
                BETWEEN :from_date
                AND :to_date

        WHERE s.class_id = :student_class_id

        AND s.status = 'active'

        GROUP BY
            s.id,
            s.student_id,
            s.name,
            s.admission_no

        ORDER BY s.name
    ");

    $stmt->execute([

        ':class_id' =>
            $classId,

        ':from_date' =>
            $fromDate,

        ':to_date' =>
            $toDate,

        ':student_class_id' =>
            $classId

    ]);

    $report =
        $stmt->fetchAll();

}


$page_title =
    'Attendance Report';

$page_subtitle =
    'Student attendance summary';


require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/admin-sidebar.php';

?>

<div class="main-content">

<?php require_once __DIR__ . '/../includes/navbar.php'; ?>

<main class="page-content">

<?php require_once __DIR__ . '/../includes/alerts.php'; ?>


<div class="card mb-4">

<div class="card-body">

<form method="GET">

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

<option
    value="<?= $class['id'] ?>"
    <?= $classId ===
        (int) $class['id']
        ? 'selected'
        : ''
    ?>
>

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


<div class="col-md-3">

<label class="form-label">
    From
</label>

<input
    type="date"
    name="from_date"
    class="form-control"
    value="<?= htmlspecialchars(
        $fromDate
    ) ?>"
>

</div>


<div class="col-md-3">

<label class="form-label">
    To
</label>

<input
    type="date"
    name="to_date"
    class="form-control"
    value="<?= htmlspecialchars(
        $toDate
    ) ?>"
>

</div>


<div class="col-md-2">

<label class="form-label">
    &nbsp;
</label>

<button
    type="submit"
    class="btn btn-success w-100"
>

<i class="fa-solid fa-filter me-2"></i>

View

</button>

</div>

</div>

</form>

</div>

</div>


<?php if ($classId > 0): ?>

<div class="card">

<div class="card-header">

Attendance Summary

</div>


<div class="table-responsive">

<table class="table align-middle">

<thead>

<tr>

<th>#</th>
<th>Student</th>
<th>Total</th>
<th>Present</th>
<th>Absent</th>
<th>Late</th>
<th>Leave</th>
<th>Percentage</th>
<th>Risk</th>

</tr>

</thead>


<tbody>

<?php foreach (
    $report
    as $index => $row
): ?>


<?php

$total =
    (int) (
        $row['total_classes']
        ?? 0
    );

$attended =
    (int) (
        $row['attended_classes']
        ?? 0
    );

$percentage =
    calculate_attendance_percentage(
        $total,
        $attended
    );

$risk =
    attendance_risk_level(
        $percentage
    );

$riskClass =
    match ($risk) {

        'Normal' =>
            'bg-success',

        'Warning' =>
            'bg-warning text-dark',

        default =>
            'bg-danger'
    };

?>


<tr>

<td>
    <?= $index + 1 ?>
</td>


<td>

<div class="fw-semibold">

<?= htmlspecialchars(
    $row['name']
) ?>

</div>

<small class="text-muted">

<?= htmlspecialchars(
    $row['student_id']
) ?>

</small>

</td>


<td>
    <?= $total ?>
</td>


<td class="text-success fw-semibold">

<?= $attended ?>

</td>


<td class="text-danger">

<?= (int) (
    $row['absent_classes']
    ?? 0
) ?>

</td>


<td>

<?= (int) (
    $row['late_classes']
    ?? 0
) ?>

</td>


<td>

<?= (int) (
    $row['leave_classes']
    ?? 0
) ?>

</td>


<td>

<strong>

<?= number_format(
    $percentage,
    2
) ?>%

</strong>

</td>


<td>

<span class="badge <?= $riskClass ?>">

<?= htmlspecialchars(
    $risk
) ?>

</span>

</td>

</tr>


<?php endforeach; ?>

</tbody>

</table>

</div>

</div>

<?php endif; ?>

</main>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>

</div>