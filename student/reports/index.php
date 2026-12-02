<?php

require_once '../../config/config.php';
require_once '../includes/auth.php';

require_student();

$page_title =
    'My Reports';

require_once '../../includes/header.php';
require_once '../../includes/navbar.php';
require_once '../../includes/student-sidebar.php';
?>

<div class="container-fluid py-4">

    <h2 class="fw-bold mb-4">
        My Reports
    </h2>

    <div class="row g-4">

        <div class="col-md-6">

            <a
                href="academic.php"
                class="text-decoration-none"
            >

                <div class="
                    card
                    border-0
                    shadow-sm
                    rounded-4
                ">

                    <div class="card-body">

                        <i class="
                            fa-solid
                            fa-graduation-cap
                            fs-2
                            mb-3
                        "></i>

                        <h5>
                            Academic Report
                        </h5>

                        <p class="text-muted mb-0">
                            Attendance, exams,
                            results and academic
                            performance.
                        </p>

                    </div>

                </div>

            </a>

        </div>


        <div class="col-md-6">

            <a
                href="fees.php"
                class="text-decoration-none"
            >

                <div class="
                    card
                    border-0
                    shadow-sm
                    rounded-4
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
                            Your fee, payments
                            and outstanding balance.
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