<?php

require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/../config/config.php';

require_admin();

require_once
    __DIR__ .
    '/../includes/attendance-functions.php';


$studentId =
    (int) ($_GET['student_id'] ?? 0);


if ($studentId <= 0) {

    $_SESSION['error'] =
        'Invalid student.';

    header('Location: students.php');
    exit;
}


/*
|--------------------------------------------------------------------------
| Student
|--------------------------------------------------------------------------
*/

$stmt = $pdo->prepare("
    SELECT

        s.*,

        c.name AS class_name,
        c.section

    FROM students s

    LEFT JOIN classes c
        ON c.id = s.class_id

    WHERE s.id = :id

    LIMIT 1
");

$stmt->execute([
    ':id' => $studentId
]);

$student =
    $stmt->fetch();


if (!$student) {

    $_SESSION['error'] =
        'Student not found.';

    header('Location: students.php');
    exit;
}


/*
|--------------------------------------------------------------------------
| Overall attendance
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
| Subject-wise attendance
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


/*
|--------------------------------------------------------------------------
| Recent attendance
|--------------------------------------------------------------------------
*/

$stmt = $pdo->prepare("
    SELECT

        a.attendance_date,

        sub.name AS subject_name,

        ad.status,
        ad.remarks

    FROM attendance_details ad

    INNER JOIN attendance a
        ON a.id = ad.attendance_id

    INNER JOIN subjects sub
        ON sub.id = a.subject_id

    WHERE ad.student_id = :student_id

    ORDER BY
        a.attendance_date DESC

    LIMIT 30
");

$stmt->execute([
    ':student_id' =>
        $studentId
]);

$recent =
    $stmt->fetchAll();


$page_title =
    'Student Attendance';

$page_subtitle =
    $student['name'];


require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/admin-sidebar.php';

?>

<div class="main-content">

<?php require_once __DIR__ . '/../includes/navbar.php'; ?>

<main class="page-content">

<?php require_once __DIR__ . '/../includes/alerts.php'; ?>


<div class="card mb-4">

<div class="card-body">

<h4>
    <?= htmlspecialchars(
        $student['name']
    ) ?>
</h4>

<p class="text-muted mb-0">

Student ID:
<?= htmlspecialchars(
    $student['student_id']
) ?>

<br>

Class:
<?= htmlspecialchars(
    $student['class_name'] ?? '-'
) ?>

</p>

</div>

</div>


<div class="row g-4 mb-4">


<div class="col-md-3">

<div class="card">

<div class="card-body text-center">

<h2>
    <?= number_format(
        $percentage,
        1
    ) ?>%
</h2>

<p class="text-muted mb-0">
    Attendance
</p>

</div>

</div>

</div>


<div class="col-md-3">

<div class="card">

<div class="card-body text-center">

<h2>
    <?= $total ?>
</h2>

<p class="text-muted mb-0">
    Total Classes
</p>

</div>

</div>

</div>


<div class="col-md-3">

<div class="card">

<div class="card-body text-center">

<h2 class="text-success">
    <?= $attended ?>
</h2>

<p class="text-muted mb-0">
    Attended
</p>

</div>

</div>

</div>


<div class="col-md-3">

<div class="card">

<div class="card-body text-center">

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

<h4 class="<?= $riskClass ?>">

<?= htmlspecialchars(
    $risk
) ?>

</h4>

<p class="text-muted mb-0">
    Attendance Risk
</p>

</div>

</div>

</div>

</div>


<!-- Subject-wise -->

<div class="card mb-4">

<div class="card-header">
    Subject-wise Attendance
</div>

<div class="table-responsive">

<table class="table">

<thead>

<tr>

<th>Subject</th>
<th>Total</th>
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


<!-- Recent -->

<div class="card">

<div class="card-header">
    Recent Attendance
</div>

<div class="table-responsive">

<table class="table">

<thead>

<tr>

<th>Date</th>
<th>Subject</th>
<th>Status</th>

</tr>

</thead>

<tbody>

<?php foreach (
    $recent
    as $item
): ?>

<tr>

<td>

<?= htmlspecialchars(
    date(
        'd M Y',
        strtotime(
            $item['attendance_date']
        )
    )
) ?>

</td>

<td>

<?= htmlspecialchars(
    $item['subject_name']
) ?>

</td>

<td>

<span
    class="badge
        <?= attendance_badge_class(
            $item['status']
        )
        ?>"
>

<?= htmlspecialchars(
    ucfirst(
        $item['status']
    )
) ?>

</span>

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