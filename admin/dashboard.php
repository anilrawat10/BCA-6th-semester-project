<?php

require_once __DIR__ . '/includes/auth.php';

require_once __DIR__ . '/dashboard-data.php';


/*
|--------------------------------------------------------------------------
| Page Configuration
|--------------------------------------------------------------------------
*/

$page_title = 'Admin Dashboard';

$page_subtitle =
    'Overview of Gyan Kendra management system';

$base_path = '../';


/*
|--------------------------------------------------------------------------
| Shared Header
|--------------------------------------------------------------------------
*/

require_once __DIR__ . '/../includes/header.php';


/*
|--------------------------------------------------------------------------
| Admin Sidebar
|--------------------------------------------------------------------------
*/

require_once __DIR__ . '/../includes/admin-sidebar.php';

?>


<div class="main-content">


    <?php

    require_once __DIR__ . '/../includes/navbar.php';

    ?>


    <main class="page-content">


        <!-- Alerts -->

        <?php

        require_once __DIR__ . '/../includes/alerts.php';

        ?>


        <!-- Page Header -->

        <?php

        require_once __DIR__ . '/../includes/page-header.php';

        ?>


        <!-- =====================================================
             WELCOME CARD
        ====================================================== -->

        <div class="card mb-4">

            <div class="card-body">

                <div class="row align-items-center">

                    <div class="col-lg-8">

                        <h3 class="mb-2">

                            Welcome back,
                            <?= htmlspecialchars(
                                current_user_name()
                            ) ?>!

                        </h3>

                        <p class="text-muted mb-0">

                            Here's what's happening
                            across Gyan Kendra today.

                        </p>

                    </div>


                    <div
                        class="
                            col-lg-4
                            text-lg-end
                            mt-3
                            mt-lg-0
                        "
                    >

                        <i
                            class="
                                fa-solid
                                fa-graduation-cap
                                fa-4x
                            "
                            style="color:#087f73;"
                        ></i>

                    </div>

                </div>

            </div>

        </div>


        <!-- =====================================================
             STATISTICS
        ====================================================== -->

        <div class="row g-4 mb-4">


            <!-- Active Students -->

            <div class="col-xl-3 col-md-6">

                <?php

                $stat_title =
                    'Active Students';

                $stat_value =
                    number_format(
                        $dashboard['active_students']
                    );

                $stat_icon =
                    'fa-user-graduate';

                $stat_color =
                    'green';

                require __DIR__ .
                    '/../includes/stat-card.php';

                ?>

            </div>


            <!-- Total Collected -->

            <div class="col-xl-3 col-md-6">

                <?php

                $stat_title =
                    'Total Collected';

                $stat_value =
                    'Rs. ' .
                    number_format(
                        $dashboard['total_collected'],
                        2
                    );

                $stat_icon =
                    'fa-money-bill-wave';

                $stat_color =
                    'teal';

                require __DIR__ .
                    '/../includes/stat-card.php';

                ?>

            </div>


            <!-- Pending Fees -->

            <div class="col-xl-3 col-md-6">

                <?php

                $stat_title =
                    'Pending Fees';

                $stat_value =
                    'Rs. ' .
                    number_format(
                        $dashboard['pending_fees'],
                        2
                    );

                $stat_icon =
                    'fa-clock';

                $stat_color =
                    'orange';

                require __DIR__ .
                    '/../includes/stat-card.php';

                ?>

            </div>


            <!-- Expenses -->

            <div class="col-xl-3 col-md-6">

                <?php

                $stat_title =
                    'Total Expenses';

                $stat_value =
                    'Rs. ' .
                    number_format(
                        $dashboard['total_expenses'],
                        2
                    );

                $stat_icon =
                    'fa-receipt';

                $stat_color =
                    'red';

                require __DIR__ .
                    '/../includes/stat-card.php';

                ?>

            </div>

        </div>


        <!-- =====================================================
             CHARTS
        ====================================================== -->

        <div class="row g-4 mb-4">


            <!-- Monthly Fee Collection -->

            <div class="col-lg-8">

                <div class="card h-100">

                    <div
                        class="
                            card-header
                            d-flex
                            justify-content-between
                            align-items-center
                        "
                    >

                        <span>

                            <i
                                class="
                                    fa-solid
                                    fa-chart-line
                                    me-2
                                "
                            ></i>

                            Monthly Fee Collection

                        </span>

                        <span
                            class="
                                badge
                                bg-light
                                text-dark
                            "
                        >

                            <?= date('Y') ?>

                        </span>

                    </div>


                    <div class="card-body">

                        <div
                            style="
                                position:relative;
                                height:320px;
                            "
                        >

                            <canvas
                                id="feeCollectionChart"
                            ></canvas>

                        </div>

                    </div>

                </div>

            </div>


            <!-- Students By Class -->

            <div class="col-lg-4">

                <div class="card h-100">

                    <div class="card-header">

                        <i
                            class="
                                fa-solid
                                fa-users
                                me-2
                            "
                        ></i>

                        Students by Class

                    </div>


                    <div class="card-body">

                        <div
                            style="
                                position:relative;
                                height:320px;
                            "
                        >

                            <canvas
                                id="studentsClassChart"
                            ></canvas>

                        </div>

                    </div>

                </div>

            </div>

        </div>


        <!-- =====================================================
             QUICK ACTIONS
        ====================================================== -->

        <div class="card mb-4">

            <div class="card-header">

                <i
                    class="
                        fa-solid
                        fa-bolt
                        me-2
                    "
                ></i>

                Quick Actions

            </div>


            <div class="card-body">

                <div class="row g-3">


                    <div class="col-xl-3 col-lg-4 col-md-6">

                        <a
                            href="students.php"
                            class="quick-action"
                        >

                            <div class="quick-action-icon">

                                <i
                                    class="
                                        fa-solid
                                        fa-user-plus
                                    "
                                ></i>

                            </div>

                            <span>
                                New Admission
                            </span>

                        </a>

                    </div>


                    <div class="col-xl-3 col-lg-4 col-md-6">

                        <a
                            href="payments.php"
                            class="quick-action"
                        >

                            <div class="quick-action-icon">

                                <i
                                    class="
                                        fa-solid
                                        fa-money-bill
                                    "
                                ></i>

                            </div>

                            <span>
                                Quick Collect
                            </span>

                        </a>

                    </div>


                    <div class="col-xl-3 col-lg-4 col-md-6">

                        <a
                            href="attendance.php"
                            class="quick-action"
                        >

                            <div class="quick-action-icon">

                                <i
                                    class="
                                        fa-solid
                                        fa-calendar-check
                                    "
                                ></i>

                            </div>

                            <span>
                                Attendance
                            </span>

                        </a>

                    </div>


                    <div class="col-xl-3 col-lg-4 col-md-6">

                        <a
                            href="fees.php"
                            class="quick-action"
                        >

                            <div class="quick-action-icon">

                                <i
                                    class="
                                        fa-solid
                                        fa-list
                                    "
                                ></i>

                            </div>

                            <span>
                                Fee Structure
                            </span>

                        </a>

                    </div>


                    <div class="col-xl-3 col-lg-4 col-md-6">

                        <a
                            href="expenses.php"
                            class="quick-action"
                        >

                            <div class="quick-action-icon">

                                <i
                                    class="
                                        fa-solid
                                        fa-receipt
                                    "
                                ></i>

                            </div>

                            <span>
                                Add Expense
                            </span>

                        </a>

                    </div>


                    <div class="col-xl-3 col-lg-4 col-md-6">

                        <a
                            href="reports.php"
                            class="quick-action"
                        >

                            <div class="quick-action-icon">

                                <i
                                    class="
                                        fa-solid
                                        fa-chart-pie
                                    "
                                ></i>

                            </div>

                            <span>
                                Reports
                            </span>

                        </a>

                    </div>


                    <div class="col-xl-3 col-lg-4 col-md-6">

                        <a
                            href="notices.php"
                            class="quick-action"
                        >

                            <div class="quick-action-icon">

                                <i
                                    class="
                                        fa-solid
                                        fa-bullhorn
                                    "
                                ></i>

                            </div>

                            <span>
                                Post Notice
                            </span>

                        </a>

                    </div>


                    <div class="col-xl-3 col-lg-4 col-md-6">

                        <a
                            href="reports.php"
                            class="quick-action"
                        >

                            <div class="quick-action-icon">

                                <i
                                    class="
                                        fa-solid
                                        fa-file-export
                                    "
                                ></i>

                            </div>

                            <span>
                                Export Data
                            </span>

                        </a>

                    </div>

                </div>

            </div>

        </div>


        <!-- =====================================================
             TABLES
        ====================================================== -->

        <div class="row g-4 mb-4">


            <!-- Recent Payments -->

            <div class="col-lg-7">

                <div class="card table-card h-100">

                    <div
                        class="
                            card-header
                            d-flex
                            justify-content-between
                            align-items-center
                        "
                    >

                        <span>

                            <i
                                class="
                                    fa-solid
                                    fa-credit-card
                                    me-2
                                "
                            ></i>

                            Recent Payments

                        </span>

                        <a
                            href="payments.php"
                            class="small"
                        >

                            View All

                        </a>

                    </div>


                    <div class="table-responsive">

                        <table class="table">

                            <thead>

                            <tr>

                                <th>
                                    Student
                                </th>

                                <th>
                                    Amount
                                </th>

                                <th>
                                    Method
                                </th>

                                <th>
                                    Date
                                </th>

                            </tr>

                            </thead>


                            <tbody>

                            <?php if (
                                empty(
                                    $dashboard[
                                        'recent_payments'
                                    ]
                                )
                            ): ?>

                                <tr>

                                    <td
                                        colspan="4"
                                        class="text-center
                                               text-muted
                                               py-4"
                                    >

                                        No payments found.

                                    </td>

                                </tr>

                            <?php else: ?>


                                <?php foreach (
                                    $dashboard[
                                        'recent_payments'
                                    ]
                                    as $payment
                                ): ?>

                                    <tr>

                                        <td>

                                            <div
                                                class="fw-semibold"
                                            >

                                                <?= htmlspecialchars(
                                                    $payment[
                                                        'student_name'
                                                    ]
                                                ) ?>

                                            </div>

                                            <small
                                                class="text-muted"
                                            >

                                                <?= htmlspecialchars(
                                                    $payment[
                                                        'student_id'
                                                    ]
                                                ) ?>

                                            </small>

                                        </td>


                                        <td>

                                            <strong>

                                                Rs.
                                                <?= number_format(
                                                    $payment[
                                                        'amount'
                                                    ],
                                                    2
                                                ) ?>

                                            </strong>

                                        </td>


                                        <td>

                                            <span
                                                class="
                                                    status-badge
                                                    status-info
                                                "
                                            >

                                                <?= htmlspecialchars(
                                                    ucfirst(
                                                        $payment[
                                                            'payment_method'
                                                        ]
                                                    )
                                                ) ?>

                                            </span>

                                        </td>


                                        <td>

                                            <?= date(
                                                'M d, Y',
                                                strtotime(
                                                    $payment[
                                                        'payment_date'
                                                    ]
                                                )
                                            ) ?>

                                        </td>

                                    </tr>

                                <?php endforeach; ?>


                            <?php endif; ?>

                            </tbody>

                        </table>

                    </div>

                </div>

            </div>


            <!-- Fee Defaulters -->

            <div class="col-lg-5">

                <div class="card table-card h-100">

                    <div
                        class="
                            card-header
                            d-flex
                            justify-content-between
                            align-items-center
                        "
                    >

                        <span>

                            <i
                                class="
                                    fa-solid
                                    fa-triangle-exclamation
                                    me-2
                                "
                            ></i>

                            Top Fee Defaulters

                        </span>

                        <a
                            href="fees.php"
                            class="small"
                        >

                            View All

                        </a>

                    </div>


                    <div class="table-responsive">

                        <table class="table">

                            <thead>

                            <tr>

                                <th>
                                    Student
                                </th>

                                <th>
                                    Outstanding
                                </th>

                            </tr>

                            </thead>


                            <tbody>

                            <?php if (
                                empty(
                                    $dashboard[
                                        'fee_defaulters'
                                    ]
                                )
                            ): ?>

                                <tr>

                                    <td
                                        colspan="2"
                                        class="
                                            text-center
                                            text-muted
                                            py-4
                                        "
                                    >

                                        No outstanding fees.

                                    </td>

                                </tr>

                            <?php else: ?>


                                <?php foreach (
                                    $dashboard[
                                        'fee_defaulters'
                                    ]
                                    as $defaulter
                                ): ?>

                                    <tr>

                                        <td>

                                            <div
                                                class="fw-semibold"
                                            >

                                                <?= htmlspecialchars(
                                                    $defaulter[
                                                        'name'
                                                    ]
                                                ) ?>

                                            </div>

                                            <small
                                                class="text-muted"
                                            >

                                                <?= htmlspecialchars(
                                                    $defaulter[
                                                        'student_id'
                                                    ]
                                                ) ?>

                                            </small>

                                        </td>


                                        <td>

                                            <span
                                                class="
                                                    status-badge
                                                    status-danger
                                                "
                                            >

                                                Rs.
                                                <?= number_format(
                                                    $defaulter[
                                                        'outstanding'
                                                    ],
                                                    2
                                                ) ?>

                                            </span>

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


        <!-- =====================================================
             NOTICES + AI
        ====================================================== -->

        <div class="row g-4 mb-4">


            <!-- Latest Notices -->

            <div class="col-lg-7">

                <div class="card">

                    <div
                        class="
                            card-header
                            d-flex
                            justify-content-between
                            align-items-center
                        "
                    >

                        <span>

                            <i
                                class="
                                    fa-solid
                                    fa-bullhorn
                                    me-2
                                "
                            ></i>

                            Latest Notices

                        </span>

                        <a
                            href="notices.php"
                            class="small"
                        >

                            View All

                        </a>

                    </div>


                    <div class="card-body">

                        <?php if (
                            empty(
                                $dashboard[
                                    'latest_notices'
                                ]
                            )
                        ): ?>

                            <div
                                class="
                                    text-center
                                    text-muted
                                    py-4
                                "
                            >

                                <i
                                    class="
                                        fa-solid
                                        fa-bell-slash
                                        fa-2x
                                        mb-2
                                    "
                                ></i>

                                <p class="mb-0">

                                    No published notices.

                                </p>

                            </div>

                        <?php else: ?>


                            <?php foreach (
                                $dashboard[
                                    'latest_notices'
                                ]
                                as $notice
                            ): ?>

                                <div
                                    class="
                                        d-flex
                                        align-items-center
                                        gap-3
                                        border-bottom
                                        py-3
                                    "
                                >

                                    <div
                                        class="
                                            quick-action-icon
                                            flex-shrink-0
                                        "
                                    >

                                        <i
                                            class="
                                                fa-solid
                                                fa-bullhorn
                                            "
                                        ></i>

                                    </div>


                                    <div
                                        class="flex-grow-1"
                                    >

                                        <div
                                            class="fw-semibold"
                                        >

                                            <?= htmlspecialchars(
                                                $notice[
                                                    'title'
                                                ]
                                            ) ?>

                                        </div>

                                        <small
                                            class="text-muted"
                                        >

                                            <?= date(
                                                'M d, Y',
                                                strtotime(
                                                    $notice[
                                                        'notice_date'
                                                    ]
                                                )
                                            ) ?>

                                        </small>

                                    </div>

                                </div>

                            <?php endforeach; ?>


                        <?php endif; ?>

                    </div>

                </div>

            </div>


            <!-- AI Insights -->

            <div class="col-lg-5">

                <div class="card h-100">

                    <div class="card-header">

                        <i
                            class="
                                fa-solid
                                fa-robot
                                me-2
                            "
                        ></i>

                        AI Insights

                    </div>


                    <div class="card-body">


                        <div class="ai-card mb-3">

                            <div class="ai-card-title">

                                Students At Risk

                            </div>

                            <p class="ai-card-text">

                                <strong>
                                    <?= number_format(
                                        $dashboard[
                                            'students_at_risk'
                                        ]
                                    ) ?>
                                </strong>

                                students currently have
                                an "At Risk" prediction.

                            </p>

                        </div>


                        <div class="ai-card mb-3">

                            <div class="ai-card-title">

                                Attendance Alerts

                            </div>

                            <p class="ai-card-text">

                                <strong>
                                    <?= number_format(
                                        $dashboard[
                                            'attendance_alerts'
                                        ]
                                    ) ?>
                                </strong>

                                active attendance alerts
                                require attention.

                            </p>

                        </div>


                        <div class="alert alert-light mb-0">

                            <small>

                                <i
                                    class="
                                        fa-solid
                                        fa-circle-info
                                        me-1
                                    "
                                ></i>

                                AI results are estimates/
                                recommendations and should
                                not be treated as guaranteed
                                outcomes.

                            </small>

                        </div>

                    </div>

                </div>

            </div>

        </div>


    </main>


    <?php

    require_once __DIR__ . '/../includes/footer.php';

    ?>

</div>


<!-- =========================================================
     CHART DATA
========================================================= -->

<script>

const monthlyFeeLabels =
    <?= json_encode(
        $dashboard['monthly_fee_labels']
    ) ?>;

const monthlyFeeValues =
    <?= json_encode(
        $dashboard['monthly_fee_values']
    ) ?>;


const classLabels =
    <?= json_encode(
        $dashboard['class_labels']
    ) ?>;

const classValues =
    <?= json_encode(
        $dashboard['class_values']
    ) ?>;


/*
|--------------------------------------------------------------------------
| Monthly Fee Collection Chart
|--------------------------------------------------------------------------
*/

const feeCanvas =
    document.getElementById(
        'feeCollectionChart'
    );

if (feeCanvas) {

    new Chart(
        feeCanvas,
        {
            type: 'line',

            data: {

                labels: monthlyFeeLabels,

                datasets: [

                    {
                        label:
                            'Fee Collection (Rs.)',

                        data:
                            monthlyFeeValues,

                        fill: true,

                        tension: 0.35,

                        borderWidth: 2,

                        pointRadius: 4
                    }

                ]
            },

            options: {

                responsive: true,

                maintainAspectRatio: false,

                interaction: {

                    intersect: false,

                    mode: 'index'
                },

                plugins: {

                    legend: {

                        display: true
                    },

                    tooltip: {

                        callbacks: {

                            label:
                                function(context) {

                                    return (
                                        ' Rs. ' +
                                        Number(
                                            context.raw
                                        ).toLocaleString(
                                            'en-NP',
                                            {
                                                minimumFractionDigits: 2
                                            }
                                        )
                                    );
                                }
                        }
                    }
                },

                scales: {

                    y: {

                        beginAtZero: true,

                        ticks: {

                            callback:
                                function(value) {

                                    return 'Rs. ' +
                                        Number(
                                            value
                                        ).toLocaleString(
                                            'en-NP'
                                        );
                                }
                        }
                    }
                }
            }
        }
    );
}


/*
|--------------------------------------------------------------------------
| Students By Class Chart
|--------------------------------------------------------------------------
*/

const classCanvas =
    document.getElementById(
        'studentsClassChart'
    );

if (classCanvas) {

    new Chart(
        classCanvas,
        {
            type: 'doughnut',

            data: {

                labels: classLabels,

                datasets: [

                    {
                        label:
                            'Students',

                        data:
                            classValues,

                        borderWidth: 1
                    }

                ]
            },

            options: {

                responsive: true,

                maintainAspectRatio: false,

                plugins: {

                    legend: {

                        position: 'bottom'
                    }
                }
            }
        }
    );
}

</script>