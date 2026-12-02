<?php

require_once __DIR__ . '/../config/config.php';

require_student();

require_once
    __DIR__ .
    '/../includes/attendance-functions.php';


$studentId =
    (int) ($_SESSION['student_id'] ?? 0);


if ($studentId <= 0) {

    $_SESSION['error'] =
        'Student account not linked.';

    header('Location: dashboard.php');
    exit;
}


/*
|--------------------------------------------------------------------------
| Summary
|--------------------------------------------------------------------------
*/

$stmt = $pdo->prepare("
    SELECT

        COUNT(ad.id) AS total_classes,

        SUM(
            CASE
                WHEN ad.status IN
                    ('present', 'late')
                THEN 1
                ELSE 0
            END
        ) AS attended,

        SUM(
            CASE
                WHEN ad.status = 'absent'
                THEN 1
                ELSE 0
            END
        ) AS absent,

        SUM(
            CASE
                WHEN ad.status = 'late'
                THEN 1
                ELSE 0
            END
        ) AS late,

        SUM(
            CASE
                WHEN ad.status = 'leave'
                THEN 1
                ELSE 0
            END
        ) AS leave_count

    FROM attendance_details ad

    INNER JOIN attendance a
        ON a.id = ad.attendance_id

    WHERE ad.student_id = :student_id
");

$stmt->execute([
    ':student_id' =>
        $studentId
]);

$summary =
    $stmt->fetch();


$total =
    (int) (
        $summary['total_classes']
        ?? 0
    );

$attended =
    (int) (
        $summary['attended']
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


/*
|--------------------------------------------------------------------------
| Subject-wise
|--------------------------------------------------------------------------
*/

$stmt = $pdo->prepare("
    SELECT

        sub.name AS subject_name,

        COUNT(ad.id) AS total_classes,

        SUM(
            CASE
                WHEN ad.status IN
                    ('present', 'late')
                THEN 1
                ELSE 0
            END
        ) AS attended

    FROM attendance_details ad

    INNER JOIN attendance a
        ON a.id = ad.attendance_id

    INNER JOIN subjects sub
        ON sub.id = a.subject_id

    WHERE ad.student_id = :student_id

    GROUP BY
        sub.id,
        sub.name

    ORDER BY sub.name
");

$stmt->execute([
    ':student_id' =>
        $studentId
]);

$subjects =
    $stmt->fetchAll();


$page_title =
    'My Attendance';

$page_subtitle =
    'Attendance overview';


require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/student-sidebar.php';

?>

<div class="main-content">

<?php require_once __DIR__ . '/../includes/navbar.php'; ?>

<main class="page-content">


<h2 class="mb-4">
    My Attendance
</h2>


<!-- Summary Cards -->

<div class="row g-4 mb-4">


<div class="col-md-3">

<div class="card">

<div class="card-body">

<small class="text-muted">
    Attendance
</small>

<h2>

<?= number_format(
    $percentage,
    1
) ?>%

</h2>

</div>

</div>

</div>


<div class="col-md-3">

<div class="card">

<div class="card-body">

<small class="text-muted">
    Total Classes
</small>

<h2>
    <?= $total ?>
</h2>

</div>

</div>

</div>


<div class="col-md-3">

<div class="card">

<div class="card-body">

<small class="text-muted">
    Attended
</small>

<h2 class="text-success">
    <?= $attended ?>
</h2>

</div>

</div>

</div>


<div class="col-md-3">

<div class="card">

<div class="card-body">

<small class="text-muted">
    Risk
</small>

<h4>

<?php

$riskClass =
    $risk === 'Normal'
        ? 'text-success'
        : (
            $risk === 'Warning'
                ? 'text-warning'
                : 'text-danger'
        );

?>

<span class="<?= $riskClass ?>">

<?= htmlspecialchars(
    $risk
) ?>

</span>

</h4>

</div>

</div>

</div>

</div>


<!-- Progress -->

<div class="card mb-4">

<div class="card-header">
    Attendance Progress
</div>

<div class="card-body">

<div class="progress" style="height:25px">

<div
    class="progress-bar"
    role="progressbar"
    style="width: <?= min(
        100,
        $percentage
    ) ?>%"
>

<?= number_format(
    $percentage,
    1
) ?>%

</div>

</div>


<div class="d-flex justify-content-between mt-2">

<small>
    0%
</small>

<small>
    Minimum required:
    <?= ATTENDANCE_NORMAL_THRESHOLD ?>%
</small>

<small>
    100%
</small>

</div>

</div>

</div>


<!-- Subject Attendance -->

<div class="card">

<div class="card-header">

Subject-wise Attendance

</div>


<div class="table-responsive">

<table class="table align-middle">

<thead>

<tr>

<th>Subject</th>
<th>Total Classes</th>
<th>Attended</th>
<th>Percentage</th>

</tr>

</thead>


<tbody>

<?php foreach (
    $subjects
    as $subject
): ?>

<?php

$subjectTotal =
    (int)
    $subject['total_classes'];

$subjectAttended =
    (int)
    $subject['attended'];

$subjectPercentage =
    calculate_attendance_percentage(
        $subjectTotal,
        $subjectAttended
    );

?>

<tr>

<td>

<?= htmlspecialchars(
    $subject['subject_name']
) ?>

</td>


<td>

<?= $subjectTotal ?>

</td>


<td>

<?= $subjectAttended ?>

</td>


<td>

<strong>

<?= number_format(
    $subjectPercentage,
    2
) ?>%

</strong>

</td>

</tr>

<?php endforeach; ?>

</tbody>

</table>

</div>

</div>

</main>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>

</div>