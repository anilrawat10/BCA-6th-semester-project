<?php

$current_page =
    basename($_SERVER['PHP_SELF']);

?>

<aside
    class="sidebar"
    id="sidebar"
>

    <!-- Brand -->

    <a
        href="../student/dashboard.php"
        class="sidebar-brand"
    >

        <div class="sidebar-logo">

            <i class="fa-solid fa-graduation-cap"></i>

        </div>

        <div>

            <div class="sidebar-brand-text">

                Gyan Kendra

            </div>

            <span class="sidebar-brand-subtitle">

                Student Portal

            </span>

        </div>

    </a>


    <nav class="sidebar-nav">


        <div class="sidebar-section-title">
            Main
        </div>


        <a
            href="../student/dashboard.php"
            class="sidebar-link
            <?= $current_page === 'dashboard.php'
                ? 'active'
                : '' ?>"
        >

            <i class="fa-solid fa-gauge-high"></i>

            <span>Dashboard</span>

        </a>


        <div class="sidebar-section-title">
            Academic
        </div>


        <a
            href="../student/attendance.php"
            class="sidebar-link
            <?= $current_page === 'attendance.php'
                ? 'active'
                : '' ?>"
        >

            <i class="fa-solid fa-calendar-check"></i>

            <span>My Attendance</span>

        </a>


        <a
            href="../student/routine.php"
            class="sidebar-link
            <?= $current_page === 'routine.php'
                ? 'active'
                : '' ?>"
        >

            <i class="fa-solid fa-calendar-days"></i>

            <span>Class Routine</span>

        </a>


        <a
            href="../student/assignments.php"
            class="sidebar-link
            <?= $current_page === 'assignments.php'
                ? 'active'
                : '' ?>"
        >

            <i class="fa-solid fa-file-pen"></i>

            <span>Assignments</span>

        </a>


        <a
            href="../student/exams.php"
            class="sidebar-link
            <?= $current_page === 'exams.php'
                ? 'active'
                : '' ?>"
        >

            <i class="fa-solid fa-file-lines"></i>

            <span>Exams</span>

        </a>


        <a
            href="../student/results.php"
            class="sidebar-link
            <?= $current_page === 'results.php'
                ? 'active'
                : '' ?>"
        >

            <i class="fa-solid fa-chart-column"></i>

            <span>My Results</span>

        </a>


        <div class="sidebar-section-title">
            Finance
        </div>
        

        <a href="<?= $base_path ?? '../' ?>student/dashboard.php"
   class="nav-link">

    <i class="fa-solid fa-gauge"></i>

    <span>Dashboard</span>

</a>


<a href="<?= $base_path ?? '../' ?>student/attendance.php"
   class="nav-link">

    <i class="fa-solid fa-calendar-check"></i>

    <span>Attendance</span>

</a>


<a href="<?= $base_path ?? '../' ?>student/assignments.php"
   class="nav-link">

    <i class="fa-solid fa-book"></i>

    <span>Assignments</span>

</a>


<a href="<?= $base_path ?? '../' ?>student/exam_schedule.php"
   class="nav-link">

    <i class="fa-solid fa-calendar-days"></i>

    <span>Exams</span>

</a>


<a href="<?= $base_path ?? '../' ?>student/results.php"
   class="nav-link">

    <i class="fa-solid fa-award"></i>

    <span>Results</span>

</a>


<a href="<?= $base_path ?? '../' ?>student/fees.php"
   class="nav-link">

    <i class="fa-solid fa-money-bill-wave"></i>

    <span>Fees</span>

</a>


<a href="<?= $base_path ?? '../' ?>student/notices.php"
   class="nav-link">

    <i class="fa-solid fa-bullhorn"></i>

    <span>Notices</span>

</a>


<a href="<?= $base_path ?? '../' ?>student/messages.php"
   class="nav-link">

    <i class="fa-solid fa-envelope"></i>

    <span>Messages</span>

</a>

        <a
            href="../student/fees.php"
            class="sidebar-link
            <?= $current_page === 'fees.php'
                ? 'active'
                : '' ?>"
        >

            <i class="fa-solid fa-money-bill-wave"></i>

            <span>My Fees</span>

        </a>

        <a
             href="<?= $base_path ?? '../' ?>admin/online-payments.php"
             class="nav-link">

            <i class="fa-solid fa-globe"></i>
            <span>Online Payments</span>
        </a>


        <a
            href="../student/payments.php"
            class="sidebar-link
            <?= $current_page === 'payments.php'
                ? 'active'
                : '' ?>"
        >

            <i class="fa-solid fa-credit-card"></i>

            <span>Payments</span>

        </a>


        <a
    href="<?= $base_path ?? '../' ?>student/attendance.php"
    class="nav-link"
>
    <i class="fa-solid fa-calendar-check"></i>
    <span>My Attendance</span>
</a>


<a href="<?= $base_path ?? '../' ?>student/fees.php"
   class="nav-link">

    <i class="fa-solid fa-money-bill-wave"></i>

    <span>Fees</span>

</a>

<a href="<?= $base_path ?? '../' ?>student/payment-history.php"
   class="nav-link">

    <i class="fa-solid fa-clock-rotate-left"></i>

    <span>Payment History</span>

</a>

<a
    href="<?= $base_path ?? '../' ?>student/exams.php"
    class="nav-link">

    <i class="fa-solid fa-file-pen"></i>

    <span>Exams</span>

</a>

<a
    href="<?= $base_path ?? '../' ?>student/chatbot.php"
    class="nav-link"
>

    <i class="fa-solid fa-robot"></i>

    <span>AI Assistant</span>

</a>

<a href="<?= $base_path ?? '../' ?>student/ai-performance.php"
   class="nav-link">

    <i class="fa-solid fa-brain"></i>

    <span>AI Performance</span>

</a>

<a
    href="<?= $base_path ?? '../' ?>student/ai-recommendations.php"
    class="nav-link"
>

    <i class="fa-solid fa-lightbulb"></i>

    <span>AI Recommendations</span>

</a>

<a
    href="<?= $base_path ?? '../' ?>student/exam-schedule.php"
    class="nav-link">

    <i class="fa-solid fa-calendar-days"></i>

    <span>Exam Schedule</span>

</a>

<a
    href="<?= $base_path ?? '../' ?>student/reports/index.php"
    class="nav-link"
>
    <i class="fa-solid fa-chart-line"></i>
    <span>My Reports</span>
</a>

<a
    href="<?= $base_path ?? '../' ?>student/results.php"
    class="nav-link">

    <i class="fa-solid fa-chart-column"></i>

    <span>My Results</span>

</a>


        <div class="sidebar-section-title">
            Communication
        </div>


        <a
            href="../student/notices.php"
            class="sidebar-link
            <?= $current_page === 'notices.php'
                ? 'active'
                : '' ?>"
        >

            <i class="fa-solid fa-bullhorn"></i>

            <span>Notices</span>

        </a>


        <a
            href="../student/messages.php"
            class="sidebar-link
            <?= $current_page === 'messages.php'
                ? 'active'
                : '' ?>"
        >

            <i class="fa-solid fa-comments"></i>

            <span>Messages</span>

        </a>


        <a
            href="../student/leave.php"
            class="sidebar-link
            <?= $current_page === 'leave.php'
                ? 'active'
                : '' ?>"
        >

            <i class="fa-solid fa-calendar-xmark"></i>

            <span>Apply Leave</span>

        </a>


        <div class="sidebar-section-title">
            My Account
        </div>


        <a
            href="../student/profile.php"
            class="sidebar-link
            <?= $current_page === 'profile.php'
                ? 'active'
                : '' ?>"
        >

            <i class="fa-solid fa-user"></i>

            <span>My Profile</span>

        </a>


        <a
            href="../student/documents.php"
            class="sidebar-link
            <?= $current_page === 'documents.php'
                ? 'active'
                : '' ?>"
        >

            <i class="fa-solid fa-folder-open"></i>

            <span>My Documents</span>

        </a>


        <div class="sidebar-section-title">
            Smart Features
        </div>


        <a
            href="../student/ai-recommendations.php"
            class="sidebar-link
            <?= $current_page === 'ai-recommendations.php'
                ? 'active'
                : '' ?>"
        >

            <i class="fa-solid fa-robot"></i>

            <span>AI Recommendations</span>

        </a>


        <a
            href="../student/chatbot.php"
            class="sidebar-link
            <?= $current_page === 'chatbot.php'
                ? 'active'
                : '' ?>"
        >

            <i class="fa-solid fa-message"></i>

            <span>AI Assistant</span>

        </a>

        <a href="<?= $base_path ?? '../' ?>student/notices.php"
   class="nav-link">

    <i class="fa-solid fa-bullhorn"></i>

    <span>
        Notices
    </span>

</a>

<a href="<?= $base_path ?? '../' ?>student/messages.php"
   class="nav-link">

    <i class="fa-solid fa-envelope"></i>

    <span>
        Messages
    </span>

</a>


        <a
            href="../logout.php"
            class="sidebar-link"
        >

            <i class="fa-solid fa-right-from-bracket"></i>

            <span>Logout</span>

        </a>

    </nav>

</aside>


<div>
    class="sidebar-overlay"
    id="sidebarOverlay"
</div>