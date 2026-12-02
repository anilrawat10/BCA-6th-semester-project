<?php

require_once '../../config/config.php';
require_once '../includes/auth.php';

require_admin();


$page_title = 'Reports & Analytics';

require_once '../../includes/header.php';
require_once '../../includes/navbar.php';
require_once '../../includes/admin-sidebar.php';

?>

<div class="container-fluid py-4">

    <div class="mb-4">

        <h2 class="fw-bold">
            Reports & Analytics
        </h2>

        <p class="text-muted">
            Generate and export Gyan Kendra reports.
        </p>

    </div>


    <div class="row g-4">

        <!-- Students -->

        <div class="col-md-6 col-xl-4">

            <a
                href="students.php"
                class="text-decoration-none"
            >

                <div class="
                    card
                    border-0
                    shadow-sm
                    rounded-4
                    h-100
                ">

                    <div class="card-body">

                        <i class="
                            fa-solid
                            fa-user-graduate
                            fs-2
                            mb-3
                        "></i>

                        <h5>
                            Student Report
                        </h5>

                        <p class="text-muted mb-0">
                            Student list, class,
                            admission and status.
                        </p>

                    </div>

                </div>

            </a>

        </div>


        <!-- Attendance -->

        <div class="col-md-6 col-xl-4">

            <a
                href="attendance.php"
                class="text-decoration-none"
            >

                <div class="
                    card
                    border-0
                    shadow-sm
                    rounded-4
                    h-100
                ">

                    <div class="card-body">

                        <i class="
                            fa-solid
                            fa-calendar-check
                            fs-2
                            mb-3
                        "></i>

                        <h5>
                            Attendance Report
                        </h5>

                        <p class="text-muted mb-0">
                            Attendance percentage
                            and student attendance.
                        </p>

                    </div>

                </div>

            </a>

        </div>


        <!-- Fees -->

        <div class="col-md-6 col-xl-4">

            <a
                href="fees.php"
                class="text-decoration-none"
            >

                <div class="
                    card
                    border-0
                    shadow-sm
                    rounded-4
                    h-100
                ">

                    <div class="card-body">

                        <i class="
                            fa-solid
                            fa-file-invoice-dollar
                            fs-2
                            mb-3
                        "></i>

                        <h5>
                            Fee Report
                        </h5>

                        <p class="text-muted mb-0">
                            Total fees, paid amount
                            and outstanding balance.
                        </p>

                    </div>

                </div>

            </a>

        </div>


        <!-- Payments -->

        <div class="col-md-6 col-xl-4">

            <a
                href="payments.php"
                class="text-decoration-none"
            >

                <div class="
                    card
                    border-0
                    shadow-sm
                    rounded-4
                    h-100
                ">

                    <div class="card-body">

                        <i class="
                            fa-solid
                            fa-money-check-dollar
                            fs-2
                            mb-3
                        "></i>

                        <h5>
                            Payment Report
                        </h5>

                        <p class="text-muted mb-0">
                            Successful payment
                            history.
                        </p>

                    </div>

                </div>

            </a>

        </div>


        <!-- Expenses -->

        <div class="col-md-6 col-xl-4">

            <a
                href="expenses.php"
                class="text-decoration-none"
            >

                <div class="
                    card
                    border-0
                    shadow-sm
                    rounded-4
                    h-100
                ">

                    <div class="card-body">

                        <i class="
                            fa-solid
                            fa-receipt
                            fs-2
                            mb-3
                        "></i>

                        <h5>
                            Expense Report
                        </h5>

                        <p class="text-muted mb-0">
                            School expense
                            summary.
                        </p>

                    </div>

                </div>

            </a>

        </div>


        <!-- Results -->

        <div class="col-md-6 col-xl-4">

            <a
                href="results.php"
                class="text-decoration-none"
            >

                <div class="
                    card
                    border-0
                    shadow-sm
                    rounded-4
                    h-100
                ">

                    <div class="card-body">

                        <i class="
                            fa-solid
                            fa-chart-line
                            fs-2
                            mb-3
                        "></i>

                        <h5>
                            Result Report
                        </h5>

                        <p class="text-muted mb-0">
                            Examination marks,
                            grades and results.
                        </p>

                    </div>

                </div>

            </a>

        </div>

    </div>

</div>

<?php
require_once '../../includes/footer.php';
?>