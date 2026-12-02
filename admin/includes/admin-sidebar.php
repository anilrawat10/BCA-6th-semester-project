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
        href="../admin/dashboard.php"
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

                Admin Panel

            </span>

        </div>

    </a>


    <!-- Navigation -->

    <nav class="sidebar-nav">

        <div class="sidebar-section-title">
            Main
        </div>


        <a
            href="../admin/dashboard.php"
            class="sidebar-link
            <?= $current_page === 'dashboard.php'
                ? 'active'
                : '' ?>"
        >

            <i class="fa-solid fa-gauge-high"></i>

            <span>Dashboard</span>

        </a>


        <div class="sidebar-section-title">
            Academic Management
        </div>


        <a
            href="../admin/students.php"
            class="sidebar-link
            <?= $current_page === 'students.php'
                ? 'active'
                : '' ?>"
        >

            <i class="fa-solid fa-user-graduate"></i>

            <span>Students</span>

        </a>


        <a
            href="../admin/admissions.php"
            class="sidebar-link
            <?= $current_page === 'admissions.php'
                ? 'active'
                : '' ?>"
        >

            <i class="fa-solid fa-user-plus"></i>

            <span>Admissions</span>

        </a>


        <a
            href="../admin/classes.php"
            class="sidebar-link
            <?= $current_page === 'classes.php'
                ? 'active'
                : '' ?>"
        >

            <i class="fa-solid fa-school"></i>

            <span>Classes</span>

        </a>


        <a
            href="../admin/subjects.php"
            class="sidebar-link
            <?= $current_page === 'subjects.php'
                ? 'active'
                : '' ?>"
        >

            <i class="fa-solid fa-book"></i>

            <span>Subjects</span>

        </a>


        <a
            href="../admin/attendance.php"
            class="sidebar-link
            <?= $current_page === 'attendance.php'
                ? 'active'
                : '' ?>"
        >

            <i class="fa-solid fa-calendar-check"></i>

            <span>Attendance</span>

        </a>


        <a
            href="../admin/assignments.php"
            class="sidebar-link
            <?= $current_page === 'assignments.php'
                ? 'active'
                : '' ?>"
        >

            <i class="fa-solid fa-file-pen"></i>

            <span>Assignments</span>

        </a>


        <div class="sidebar-section-title">
            Exams & Results
        </div>


        <a
            href="../admin/exams.php"
            class="sidebar-link
            <?= $current_page === 'exams.php'
                ? 'active'
                : '' ?>"
        >

            <i class="fa-solid fa-file-lines"></i>

            <span>Exams</span>

        </a>


        <a
            href="../admin/marks.php"
            class="sidebar-link
            <?= $current_page === 'marks.php'
                ? 'active'
                : '' ?>"
        >

            <i class="fa-solid fa-marker"></i>

            <span>Marks</span>

        </a>


        <a
            href="../admin/results.php"
            class="sidebar-link
            <?= $current_page === 'results.php'
                ? 'active'
                : '' ?>"
        >

            <i class="fa-solid fa-chart-column"></i>

            <span>Results</span>

        </a>


        <div class="sidebar-section-title">
            Finance
        </div>


        <a
            href="../admin/fees.php"
            class="sidebar-link
            <?= $current_page === 'fees.php'
                ? 'active'
                : '' ?>"
        >

            <i class="fa-solid fa-money-bill-wave"></i>

            <span>Fees</span>

        </a>


        <a
            href="../admin/payments.php"
            class="sidebar-link
            <?= $current_page === 'payments.php'
                ? 'active'
                : '' ?>"
        >

            <i class="fa-solid fa-credit-card"></i>

            <span>Payments</span>

        </a>


        <a
            href="../admin/expenses.php"
            class="sidebar-link
            <?= $current_page === 'expenses.php'
                ? 'active'
                : '' ?>"
        >

            <i class="fa-solid fa-receipt"></i>

            <span>Expenses</span>

        </a>


        <a
            href="../admin/salary.php"
            class="sidebar-link
            <?= $current_page === 'salary.php'
                ? 'active'
                : '' ?>"
        >

            <i class="fa-solid fa-wallet"></i>

            <span>Salary</span>

        </a>


        <div class="sidebar-section-title">
            Communication
        </div>


        <a
            href="../admin/notices.php"
            class="sidebar-link
            <?= $current_page === 'notices.php'
                ? 'active'
                : '' ?>"
        >

            <i class="fa-solid fa-bullhorn"></i>

            <span>Notices</span>

        </a>


        <a
            href="../admin/messages.php"
            class="sidebar-link
            <?= $current_page === 'messages.php'
                ? 'active'
                : '' ?>"
        >

            <i class="fa-solid fa-comments"></i>

            <span>Messages</span>

        </a>


        <a
            href="../admin/leave-applications.php"
            class="sidebar-link
            <?= $current_page === 'leave-applications.php'
                ? 'active'
                : '' ?>"
        >

            <i class="fa-solid fa-calendar-xmark"></i>

            <span>Leave Applications</span>

        </a>

        <a
    href="<?= $base_path ?? '../' ?>admin/fees.php"
    class="nav-link"
>
    <i class="fa-solid fa-money-bill-wave"></i>
    <span>Fees</span>
</a>

<a
    href="<?= $base_path ?? '../' ?>admin/online-payments.php"
    class="nav-link"
>
    <i class="fa-solid fa-globe"></i>
    <span>Online Payments</span>
</a>

<a
    href="<?= $base_path ?? '../' ?>admin/classes.php"
    class="nav-link"
>
    <i class="fa-solid fa-school"></i>
    <span>Classes</span>
</a>

<a
    href="<?= $base_path ?? '../' ?>admin/subjects.php"
    class="nav-link"
>
    <i class="fa-solid fa-book"></i>
    <span>Subjects</span>
</a>

<a
    href="<?= $base_path ?? '../' ?>admin/class-subjects.php"
    class="nav-link"
>
    <i class="fa-solid fa-link"></i>
    <span>Class Subjects</span>
</a>

<a
    href="<?= $base_path ?? '../' ?>admin/attendance.php"
    class="nav-link"
>
    <i class="fa-solid fa-calendar-check"></i>
    <span>Attendance</span>
</a>

<a
    href="<?= $base_path ?? '../' ?>admin/attendance-report.php"
    class="nav-link"
>
    <i class="fa-solid fa-chart-column"></i>
    <span>Attendance Reports</span>
</a>


<a
    href="<?= $base_path ?? '../' ?>admin/payments.php"
    class="nav-link"
>
    <i class="fa-solid fa-cash-register"></i>
    <span>Payments</span>
</a>


<a
    href="<?= $base_path ?? '../' ?>admin/academics/exams.php"
    class="nav-link">

    <i class="fa-solid fa-file-pen"></i>

    <span>Exams</span>

</a>

<a
    href="<?= $base_path ?? '../' ?>admin/academics/marks-entry.php"
    class="nav-link">

    <i class="fa-solid fa-marker"></i>

    <span>Marks Entry</span>

</a>

<a
    href="<?= $base_path ?? '../' ?>admin/academics/class-result.php"
    class="nav-link">

    <i class="fa-solid fa-chart-column"></i>

    <span>Results</span>

</a>


        <div class="sidebar-section-title">
            Reports & AI
        </div>


        <a
            href="../admin/reports.php"
            class="sidebar-link
            <?= $current_page === 'reports.php'
                ? 'active'
                : '' ?>"
        >

            <i class="fa-solid fa-chart-pie"></i>

            <span>Reports</span>

        </a>


        <a
            href="../admin/ai-insights.php"
            class="sidebar-link
            <?= $current_page === 'ai-insights.php'
                ? 'active'
                : '' ?>"
        >

            <i class="fa-solid fa-robot"></i>

            <span>AI Insights</span>

        </a>


        <div class="sidebar-section-title">
            System
        </div>

        <a href="<?= $base_path ?? '../' ?>admin/finance/expenses.php"
   class="nav-link">

    <i class="fa-solid fa-wallet"></i>

    <span>
        Expenses
    </span>

</a>

<a href="<?= $base_path ?? '../' ?>admin/finance/finance-report.php"
   class="nav-link">

    <i class="fa-solid fa-chart-line"></i>

    <span>
        Finance Report
    </span>

</a>

<a
    href="<?= $base_path ?? '../' ?>admin/ai/chatbot-logs.php"
    class="nav-link"
>

    <i class="fa-solid fa-comments"></i>

    <span>Chatbot Logs</span>

</a>

<a href="<?= $base_path ?? '../' ?>admin/ai/performance.php"
   class="nav-link">

    <i class="fa-solid fa-brain"></i>

    <span>AI Performance</span>

</a>

<a
    href="<?= $base_path ?? '../' ?>admin/ai/recommendations.php"
    class="nav-link"
>

    <i class="fa-solid fa-lightbulb"></i>

    <span>AI Recommendations</span>

</a>

<a
    href="<?= $base_path ?? '../' ?>admin/reports/index.php"
    class="nav-link"
>
    <i class="fa-solid fa-chart-column"></i>
    <span>Reports</span>
</a>

<a href="<?= $base_path ?? '../' ?>admin/staff/staff.php"
   class="nav-link">

    <i class="fa-solid fa-users"></i>

    <span>
        Staff
    </span>

</a>

<a href="<?= $base_path ?? '../' ?>admin/staff/salary.php"
   class="nav-link">

    <i class="fa-solid fa-money-check-dollar"></i>

    <span>
        Salary
    </span>

</a>

<a href="<?= $base_path ?? '../' ?>admin/staff/payroll-report.php"
   class="nav-link">

    <i class="fa-solid fa-file-invoice-dollar"></i>

    <span>
        Payroll Report
    </span>

</a>


<a href="<?= $base_path ?? '../' ?>admin/communication/notices.php"
   class="nav-link">

    <i class="fa-solid fa-bullhorn"></i>

    <span>
        Notices
    </span>

</a>

<a href="<?= $base_path ?? '../' ?>admin/communication/messages.php"
   class="nav-link">

    <i class="fa-solid fa-envelope"></i>

    <span>
        Messages
    </span>

</a>


        <a
            href="../admin/settings.php"
            class="sidebar-link
            <?= $current_page === 'settings.php'
                ? 'active'
                : '' ?>"
        >

            <i class="fa-solid fa-gear"></i>

            <span>Settings</span>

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