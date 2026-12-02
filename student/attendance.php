<?php

require_once 'includes/auth.php';

require_student();

$student_id = current_student_id();

if ($student_id <= 0) {
    exit('Student profile not found.');
}


/*
|--------------------------------------------------------------------------
| Overall Attendance
|--------------------------------------------------------------------------
*/

$stmt = $pdo->prepare("
    SELECT
        COUNT(*) AS total_classes,

        COALESCE(
            SUM(
                CASE
                    WHEN status = 'present'
                    THEN 1
                    ELSE 0
                END
            ),
            0
        ) AS present_classes,

        COALESCE(
            SUM(
                CASE
                    WHEN status = 'absent'
                    THEN 1
                    ELSE 0
                END
            ),
            0
        ) AS absent_classes

    FROM attendance_details

    WHERE student_id = :student_id
");

$stmt->execute([
    'student_id' => $student_id
]);

$attendance = $stmt->fetch();

$total =
    (int)($attendance['total_classes'] ?? 0);

$present =
    (int)($attendance['present_classes'] ?? 0);

$absent =
    (int)($attendance['absent_classes'] ?? 0);

$percentage =
    $total > 0
        ? round(($present / $total) * 100, 2)
        : 0;


/*
|--------------------------------------------------------------------------
| Attendance History
|--------------------------------------------------------------------------
*/

$stmt = $pdo->prepare("
    SELECT
        a.attendance_date,
        ad.status
    FROM attendance_details ad

    INNER JOIN attendance a
        ON a.id = ad.attendance_id

    WHERE ad.student_id = :student_id

    ORDER BY a.attendance_date DESC

    LIMIT 100
");

$stmt->execute([
    'student_id' => $student_id
]);

$history = $stmt->fetchAll();


require_once '../includes/header.php';
require_once '../includes/navbar.php';
require_once '../includes/student-sidebar.php';

?>

<div class="main-content">

<div class="container-fluid py-4">

    <div class="mb-4">

        <h2 class="fw-bold">
            My Attendance
        </h2>

        <p class="text-muted">
            View your attendance record and attendance percentage.
        </p>

    </div>


    <!-- Summary -->

    <div class="row g-4 mb-4">

        <div class="col-md-3">

            <div class="academic-summary-card">

                <span>Total Classes</span>

                <h3>
                    <?= $total; ?>
                </h3>

            </div>

        </div>


        <div class="col-md-3">

            <div class="academic-summary-card">

                <span>Present</span>

                <h3 class="text-success">
                    <?= $present; ?>
                </h3>

            </div>

        </div>


        <div class="col-md-3">

            <div class="academic-summary-card">

                <span>Absent</span>

                <h3 class="text-danger">
                    <?= $absent; ?>
                </h3>

            </div>

        </div>


        <div class="col-md-3">

            <div class="academic-summary-card">

                <span>Attendance</span>

                <h3>
                    <?= number_format($percentage, 2); ?>%
                </h3>

            </div>

        </div>

    </div>


    <!-- Attendance Progress -->

    <div class="card shadow-sm mb-4">

        <div class="card-body">

            <h5>
                Attendance Progress
            </h5>

            <div class="progress attendance-progress">

                <div
                    class="progress-bar"
                    role="progressbar"
                    style="width: <?= min(100, $percentage); ?>%"
                >

                    <?= number_format($percentage, 1); ?>%

                </div>

            </div>

            <div class="mt-2 text-muted">

                <?php if ($percentage >= 75): ?>

                    Your attendance is above the minimum
                    recommended level.

                <?php elseif ($percentage >= 60): ?>

                    Your attendance requires improvement.

                <?php else: ?>

                    Your attendance is currently at high risk.

                <?php endif; ?>

            </div>

        </div>

    </div>


    <!-- History -->

    <div class="card shadow-sm">

        <div class="card-header">

            <h5 class="mb-0">
                Attendance History
            </h5>

        </div>

        <div class="table-responsive">

            <table class="table table-hover mb-0">

                <thead>

                    <tr>
                        <th>#</th>
                        <th>Date</th>
                        <th>Status</th>
                    </tr>

                </thead>

                <tbody>

                <?php if (!$history): ?>

                    <tr>

                        <td colspan="3"
                            class="text-center py-4">

                            No attendance records found.

                        </td>

                    </tr>

                <?php else: ?>

                    <?php foreach (
                        $history as $index => $row
                    ): ?>

                        <tr>

                            <td>
                                <?= $index + 1; ?>
                            </td>

                            <td>
                                <?= htmlspecialchars(
                                    $row['attendance_date']
                                ); ?>
                            </td>

                            <td>

                                <?php if (
                                    $row['status'] === 'present'
                                ): ?>

                                    <span class="badge bg-success">
                                        Present
                                    </span>

                                <?php else: ?>

                                    <span class="badge bg-danger">
                                        <?= htmlspecialchars(
                                            ucfirst(
                                                $row['status']
                                            )
                                        ); ?>
                                    </span>

                                <?php endif; ?>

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