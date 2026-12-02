<?php

require_once '../config/config.php';

if (
    !isset($_SESSION['user_id']) ||
    ($_SESSION['role'] ?? '') !== 'student'
) {
    header('Location: ../login.php');
    exit;
}

require_once 'dashboard-data.php';

$student = $dashboard['student'];

require_once '../includes/header.php';
require_once '../includes/navbar.php';
require_once '../includes/student-sidebar.php';

?>

<div class="main-content">

<div class="container-fluid py-4">


<!-- =========================================================
     Welcome
========================================================= -->

<div class="mb-4">

    <h2 class="fw-bold">

        Welcome back,
        <?= htmlspecialchars(
            $student['name']
        ); ?>!

    </h2>

    <p class="text-muted mb-0">

        Here's your academic overview.

    </p>

</div>


<!-- =========================================================
     Statistics
========================================================= -->

<div class="row g-4 mb-4">


    <!-- Attendance -->

    <div class="col-xl-3 col-md-6">

        <div class="student-stat-card">

            <div class="stat-icon attendance">

                <i class="fa-solid fa-calendar-check"></i>

            </div>

            <div>

                <span class="stat-label">
                    Attendance
                </span>

                <h3>

                    <?= number_format(
                        $dashboard['attendance_percentage'],
                        1
                    ); ?>%

                </h3>

                <small class="text-muted">

                    <?= (int)$dashboard['attended_classes']; ?>

                    /

                    <?= (int)$dashboard['total_classes']; ?>

                    classes

                </small>

            </div>

        </div>

    </div>


    <!-- Fees -->

    <div class="col-xl-3 col-md-6">

        <div class="student-stat-card">

            <div class="stat-icon fees">

                <i class="fa-solid fa-money-bill-wave"></i>

            </div>

            <div>

                <span class="stat-label">
                    Pending Fees
                </span>

                <h3>

                    Rs.
                    <?= number_format(
                        $dashboard['pending_fees'],
                        2
                    ); ?>

                </h3>

                <small class="text-muted">
                    Outstanding amount
                </small>

            </div>

        </div>

    </div>


    <!-- Exams -->

    <div class="col-xl-3 col-md-6">

        <div class="student-stat-card">

            <div class="stat-icon exams">

                <i class="fa-solid fa-file-pen"></i>

            </div>

            <div>

                <span class="stat-label">
                    Upcoming Exams
                </span>

                <h3>

                    <?= (int)
                        $dashboard['upcoming_exams_count']; ?>

                </h3>

                <small class="text-muted">
                    Scheduled exams
                </small>

            </div>

        </div>

    </div>


    <!-- Assignments -->

    <div class="col-xl-3 col-md-6">

        <div class="student-stat-card">

            <div class="stat-icon assignments">

                <i class="fa-solid fa-book"></i>

            </div>

            <div>

                <span class="stat-label">
                    Assignments
                </span>

                <h3>

                    <?= (int)
                        $dashboard['pending_assignments_count']; ?>

                </h3>

                <small class="text-muted">
                    Pending assignments
                </small>

            </div>

        </div>

    </div>

</div>


<!-- =========================================================
     Attendance + Routine
========================================================= -->

<div class="row g-4 mb-4">


    <!-- Attendance Chart -->

    <div class="col-lg-7">

        <div class="card shadow-sm h-100">

            <div class="card-header">

                <h5 class="mb-0">

                    <i class="fa-solid fa-chart-line"></i>

                    Attendance Overview

                </h5>

            </div>

            <div class="card-body">

                <canvas
                    id="attendanceChart"
                    height="110">
                </canvas>

            </div>

        </div>

    </div>


    <!-- Today's Routine -->

    <div class="col-lg-5">

        <div class="card shadow-sm h-100">

            <div class="card-header">

                <h5 class="mb-0">

                    <i class="fa-solid fa-calendar-day"></i>

                    Today's Class Routine

                </h5>

            </div>

            <div class="card-body">

                <?php if (
                    !$dashboard['today_routine']
                ): ?>

                    <p class="text-muted">

                        No class routine available
                        for today.

                    </p>

                <?php else: ?>

                    <?php foreach (
                        $dashboard['today_routine']
                        as $routine
                    ): ?>

                        <div class="routine-item">

                            <div>

                                <strong>

                                    <?= htmlspecialchars(
                                        $routine['subject_name']
                                    ); ?>

                                </strong>

                                <small class="d-block text-muted">

                                    <?= htmlspecialchars(
                                        $routine['room']
                                        ?? ''
                                    ); ?>

                                </small>

                            </div>

                            <span class="badge bg-success">

                                <?= htmlspecialchars(
                                    $routine['start_time']
                                ); ?>

                            </span>

                        </div>

                    <?php endforeach; ?>

                <?php endif; ?>

            </div>

        </div>

    </div>

</div>


<!-- =========================================================
     Upcoming Exams + Results
========================================================= -->

<div class="row g-4 mb-4">


    <!-- Exams -->

    <div class="col-lg-7">

        <div class="card shadow-sm h-100">

            <div class="card-header d-flex
                        justify-content-between">

                <h5 class="mb-0">

                    <i class="fa-solid fa-file-pen"></i>

                    Upcoming Exams

                </h5>

                <a href="exam_schedule.php"
                   class="btn btn-sm btn-outline-success">

                    View All

                </a>

            </div>

            <div class="card-body p-0">

                <div class="table-responsive">

                    <table class="table mb-0">

                        <thead>

                            <tr>

                                <th>Exam</th>
                                <th>Subject</th>
                                <th>Date</th>
                                <th>Time</th>

                            </tr>

                        </thead>

                        <tbody>

                        <?php if (
                            !$dashboard['upcoming_exams']
                        ): ?>

                            <tr>

                                <td colspan="4"
                                    class="text-center py-4">

                                    No upcoming exams.

                                </td>

                            </tr>

                        <?php else: ?>

                            <?php foreach (
                                $dashboard['upcoming_exams']
                                as $exam
                            ): ?>

                                <tr>

                                    <td>

                                        <?= htmlspecialchars(
                                            $exam['exam_name']
                                        ); ?>

                                    </td>

                                    <td>

                                        <?= htmlspecialchars(
                                            $exam['subject_name']
                                        ); ?>

                                    </td>

                                    <td>

                                        <?= htmlspecialchars(
                                            $exam['exam_date']
                                        ); ?>

                                    </td>

                                    <td>

                                        <?= htmlspecialchars(
                                            $exam['start_time']
                                        ); ?>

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


    <!-- Results -->

    <div class="col-lg-5">

        <div class="card shadow-sm h-100">

            <div class="card-header">

                <h5 class="mb-0">

                    <i class="fa-solid fa-award"></i>

                    Recent Results

                </h5>

            </div>

            <div class="card-body">

                <?php if (
                    !$dashboard['recent_results']
                ): ?>

                    <p class="text-muted">

                        No results available.

                    </p>

                <?php else: ?>

                    <?php foreach (
                        $dashboard['recent_results']
                        as $result
                    ): ?>

                        <div class="result-item">

                            <div>

                                <strong>

                                    <?= htmlspecialchars(
                                        $result['exam_name']
                                    ); ?>

                                </strong>

                                <small class="d-block text-muted">

                                    <?= number_format(
                                        $result['percentage'],
                                        2
                                    ); ?>%

                                </small>

                            </div>

                            <span class="badge bg-success">

                                <?= htmlspecialchars(
                                    $result['grade']
                                ); ?>

                            </span>

                        </div>

                    <?php endforeach; ?>

                <?php endif; ?>

            </div>

        </div>

    </div>

</div>


<!-- =========================================================
     Assignments + Notices
========================================================= -->

<div class="row g-4 mb-4">


    <!-- Assignments -->

    <div class="col-lg-6">

        <div class="card shadow-sm h-100">

            <div class="card-header">

                <h5 class="mb-0">

                    <i class="fa-solid fa-book-open"></i>

                    Pending Assignments

                </h5>

            </div>

            <div class="card-body">

                <?php if (
                    !$dashboard['assignments']
                ): ?>

                    <p class="text-muted">

                        No pending assignments.

                    </p>

                <?php else: ?>

                    <?php foreach (
                        $dashboard['assignments']
                        as $assignment
                    ): ?>

                        <div class="assignment-item">

                            <div>

                                <strong>

                                    <?= htmlspecialchars(
                                        $assignment['title']
                                    ); ?>

                                </strong>

                                <small class="d-block text-muted">

                                    <?= htmlspecialchars(
                                        $assignment['subject_name']
                                    ); ?>

                                </small>

                            </div>

                            <span class="badge bg-warning text-dark">

                                Due:
                                <?= htmlspecialchars(
                                    $assignment['due_date']
                                ); ?>

                            </span>

                        </div>

                    <?php endforeach; ?>

                <?php endif; ?>

            </div>

        </div>

    </div>


    <!-- Notices -->

    <div class="col-lg-6">

        <div class="card shadow-sm h-100">

            <div class="card-header">

                <h5 class="mb-0">

                    <i class="fa-solid fa-bullhorn"></i>

                    Latest Notices

                </h5>

            </div>

            <div class="card-body">

                <?php if (
                    !$dashboard['latest_notices']
                ): ?>

                    <p class="text-muted">

                        No latest notices.

                    </p>

                <?php else: ?>

                    <?php foreach (
                        $dashboard['latest_notices']
                        as $notice
                    ): ?>

                        <div class="notice-item">

                            <a href="notice-view.php?id=<?= (int)$notice['id']; ?>">

                                <?= htmlspecialchars(
                                    $notice['title']
                                ); ?>

                            </a>

                            <small>

                                <?= htmlspecialchars(
                                    $notice['publish_date']
                                ); ?>

                            </small>

                        </div>

                    <?php endforeach; ?>

                <?php endif; ?>

            </div>

        </div>

    </div>

</div>


<!-- =========================================================
     AI Insights
========================================================= -->

<div class="card shadow-sm mb-4">

    <div class="card-header">

        <h5 class="mb-0">

            <i class="fa-solid fa-robot"></i>

            AI Insights

        </h5>

    </div>

    <div class="card-body">

        <div class="row g-3">

            <?php foreach (
                $dashboard['ai_insights']
                as $insight
            ): ?>

                <div class="col-md-4">

                    <div class="ai-insight-card">

                        <div class="ai-icon">

                            <i class="fa-solid fa-brain"></i>

                        </div>

                        <div>

                            <h6>

                                <?= htmlspecialchars(
                                    $insight['title']
                                ); ?>

                            </h6>

                            <strong>

                                <?= htmlspecialchars(
                                    $insight['value']
                                ); ?>

                            </strong>

                            <p class="mb-0 text-muted">

                                <?= htmlspecialchars(
                                    $insight['description']
                                ); ?>

                            </p>

                        </div>

                    </div>

                </div>

            <?php endforeach; ?>

        </div>

    </div>

</div>


<!-- =========================================================
     Quick Actions
========================================================= -->

<div class="card shadow-sm">

    <div class="card-header">

        <h5 class="mb-0">

            <i class="fa-solid fa-bolt"></i>

            Quick Actions

        </h5>

    </div>

    <div class="card-body">

        <div class="row g-3">


            <div class="col-md-3 col-6">

                <a href="attendance.php"
                   class="quick-action">

                    <i class="fa-solid fa-calendar-check"></i>

                    <span>
                        View Attendance
                    </span>

                </a>

            </div>


            <div class="col-md-3 col-6">

                <a href="fees.php"
                   class="quick-action">

                    <i class="fa-solid fa-money-bill"></i>

                    <span>
                        Pay Fees
                    </span>

                </a>

            </div>


            <div class="col-md-3 col-6">

                <a href="exam_schedule.php"
                   class="quick-action">

                    <i class="fa-solid fa-calendar-days"></i>

                    <span>
                        Exam Schedule
                    </span>

                </a>

            </div>


            <div class="col-md-3 col-6">

                <a href="results.php"
                   class="quick-action">

                    <i class="fa-solid fa-award"></i>

                    <span>
                        View Results
                    </span>

                </a>

            </div>


            <div class="col-md-3 col-6">

                <a href="assignments.php"
                   class="quick-action">

                    <i class="fa-solid fa-book"></i>

                    <span>
                        Assignments
                    </span>

                </a>

            </div>


            <div class="col-md-3 col-6">

                <a href="notices.php"
                   class="quick-action">

                    <i class="fa-solid fa-bullhorn"></i>

                    <span>
                        Notices
                    </span>

                </a>

            </div>


            <div class="col-md-3 col-6">

                <a href="messages.php"
                   class="quick-action">

                    <i class="fa-solid fa-envelope"></i>

                    <span>
                        Messages
                    </span>

                    <?php if (
                        $dashboard['unread_messages'] > 0
                    ): ?>

                        <span class="badge bg-danger">

                            <?= (int)
                                $dashboard['unread_messages']; ?>

                        </span>

                    <?php endif; ?>

                </a>

            </div>


            <div class="col-md-3 col-6">

                <a href="profile.php"
                   class="quick-action">

                    <i class="fa-solid fa-user"></i>

                    <span>
                        My Profile
                    </span>

                </a>

            </div>

        </div>

    </div>

</div>

</div>

</div>


<script>

window.studentAttendanceData =
    <?= json_encode(
        $dashboard['attendance_history'],
        JSON_HEX_TAG |
        JSON_HEX_AMP |
        JSON_HEX_APOS |
        JSON_HEX_QUOT
    ); ?>;

</script>

<script src="../assets/js/student-dashboard.js"></script>

<?php require_once '../includes/footer.php'; ?>