<?php

require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/../config/config.php';

require_admin();

$id = (int) ($_GET['id'] ?? 0);

if ($id <= 0) {

    $_SESSION['error'] =
        'Invalid student ID.';

    header('Location: students.php');

    exit;
}


$stmt = $pdo->prepare("
    SELECT
        s.*,
        c.name AS class_name

    FROM students s

    LEFT JOIN classes c
        ON c.id = s.class_id

    WHERE s.id = :id

    LIMIT 1
");

$stmt->execute([
    ':id' => $id
]);

$student =
    $stmt->fetch();


if (!$student) {

    $_SESSION['error'] =
        'Student not found.';

    header('Location: students.php');

    exit;
}


$page_title =
    'Student Profile';

$page_subtitle =
    $student['name'];

require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/admin-sidebar.php';

?>

<div class="main-content">

    <?php require_once __DIR__ . '/../includes/navbar.php'; ?>

    <main class="page-content">

        <?php require_once __DIR__ . '/../includes/alerts.php'; ?>


        <div class="d-flex justify-content-between align-items-center mb-4">

            <div>

                <h2 class="mb-1">
                    Student Profile
                </h2>

                <p class="text-muted mb-0">
                    Complete student information.
                </p>

            </div>


            <div class="d-flex gap-2">

                <a
                    href="student-edit.php?id=<?= (int) $student['id'] ?>"
                    class="btn btn-primary"
                >

                    <i class="fa-solid fa-pen me-2"></i>

                    Edit

                </a>


                <a
                    href="students.php"
                    class="btn btn-light"
                >

                    Back

                </a>

            </div>

        </div>


        <div class="row g-4">


            <!-- Profile -->

            <div class="col-lg-4">

                <div class="card text-center">

                    <div class="card-body py-5">


                        <?php if (!empty($student['photo'])): ?>

                            <img
                                src="../uploads/students/<?= htmlspecialchars($student['photo']) ?>"
                                alt="Student"
                                width="140"
                                height="140"
                                class="rounded-circle mb-3"
                                style="object-fit:cover;"
                            >

                        <?php else: ?>

                            <div
                                class="
                                    rounded-circle
                                    bg-light
                                    mx-auto
                                    mb-3
                                    d-flex
                                    align-items-center
                                    justify-content-center
                                "
                                style="
                                    width:140px;
                                    height:140px;
                                "
                            >

                                <i
                                    class="
                                        fa-solid
                                        fa-user
                                        fa-4x
                                    "
                                ></i>

                            </div>

                        <?php endif; ?>


                        <h3>

                            <?= htmlspecialchars(
                                $student['name']
                            ) ?>

                        </h3>


                        <p class="text-muted mb-2">

                            <?= htmlspecialchars(
                                $student['student_id']
                            ) ?>

                        </p>


                        <span
                            class="
                                badge
                                <?= $student['status'] === 'active'
                                    ? 'bg-success'
                                    : 'bg-secondary'
                                ?>
                            "
                        >

                            <?= htmlspecialchars(
                                ucfirst(
                                    $student['status']
                                )
                            ) ?>

                        </span>

                    </div>

                </div>

            </div>


            <!-- Details -->

            <div class="col-lg-8">


                <div class="card mb-4">

                    <div class="card-header">

                        Personal Information

                    </div>


                    <div class="card-body">

                        <div class="row g-4">


                            <div class="col-md-6">

                                <small class="text-muted">
                                    Full Name
                                </small>

                                <div class="fw-semibold">

                                    <?= htmlspecialchars(
                                        $student['name']
                                    ) ?>

                                </div>

                            </div>


                            <div class="col-md-6">

                                <small class="text-muted">
                                    Gender
                                </small>

                                <div class="fw-semibold">

                                    <?= htmlspecialchars(
                                        $student['gender']
                                    ) ?>

                                </div>

                            </div>


                            <div class="col-md-6">

                                <small class="text-muted">
                                    Date of Birth
                                </small>

                                <div class="fw-semibold">

                                    <?= !empty(
                                        $student['dob']
                                    )
                                        ? date(
                                            'M d, Y',
                                            strtotime(
                                                $student['dob']
                                            )
                                        )
                                        : '-'
                                    ?>

                                </div>

                            </div>


                            <div class="col-md-6">

                                <small class="text-muted">
                                    Phone
                                </small>

                                <div class="fw-semibold">

                                    <?= htmlspecialchars(
                                        $student['phone']
                                    ) ?>

                                </div>

                            </div>


                            <div class="col-md-6">

                                <small class="text-muted">
                                    Email
                                </small>

                                <div class="fw-semibold">

                                    <?= htmlspecialchars(
                                        $student['email']
                                        ?? '-'
                                    ) ?>

                                </div>

                            </div>


                            <div class="col-md-6">

                                <small class="text-muted">
                                    Address
                                </small>

                                <div class="fw-semibold">

                                    <?= htmlspecialchars(
                                        $student['address']
                                        ?? '-'
                                    ) ?>

                                </div>

                            </div>

                        </div>

                    </div>

                </div>


                <div class="card mb-4">

                    <div class="card-header">

                        Academic Information

                    </div>


                    <div class="card-body">

                        <div class="row g-4">


                            <div class="col-md-4">

                                <small class="text-muted">
                                    Student ID
                                </small>

                                <div class="fw-semibold">

                                    <?= htmlspecialchars(
                                        $student['student_id']
                                    ) ?>

                                </div>

                            </div>


                            <div class="col-md-4">

                                <small class="text-muted">
                                    Admission No.
                                </small>

                                <div class="fw-semibold">

                                    <?= htmlspecialchars(
                                        $student['admission_no']
                                    ) ?>

                                </div>

                            </div>


                            <div class="col-md-4">

                                <small class="text-muted">
                                    Admission Date
                                </small>

                                <div class="fw-semibold">

                                    <?= date(
                                        'M d, Y',
                                        strtotime(
                                            $student[
                                                'admission_date'
                                            ]
                                        )
                                    ) ?>

                                </div>

                            </div>


                            <div class="col-md-6">

                                <small class="text-muted">
                                    Class
                                </small>

                                <div class="fw-semibold">

                                    <?= htmlspecialchars(
                                        $student['class_name']
                                        ?? '-'
                                    ) ?>

                                </div>

                            </div>


                            <div class="col-md-6">

                                <small class="text-muted">
                                    Section
                                </small>

                                <div class="fw-semibold">

                                    <?= htmlspecialchars(
                                        $student['section']
                                        ?? '-'
                                    ) ?>

                                </div>

                            </div>

                        </div>

                    </div>

                </div>


                <div class="card">

                    <div class="card-header">

                        Guardian Information

                    </div>


                    <div class="card-body">

                        <div class="row g-4">


                            <div class="col-md-6">

                                <small class="text-muted">
                                    Guardian
                                </small>

                                <div class="fw-semibold">

                                    <?= htmlspecialchars(
                                        $student[
                                            'guardian_name'
                                        ]
                                    ) ?>

                                </div>

                            </div>


                            <div class="col-md-6">

                                <small class="text-muted">
                                    Relationship
                                </small>

                                <div class="fw-semibold">

                                    <?= htmlspecialchars(
                                        $student[
                                            'guardian_relation'
                                        ]
                                        ?? '-'
                                    ) ?>

                                </div>

                            </div>


                            <div class="col-md-6">

                                <small class="text-muted">
                                    Phone
                                </small>

                                <div class="fw-semibold">

                                    <?= htmlspecialchars(
                                        $student[
                                            'guardian_phone'
                                        ]
                                    ) ?>

                                </div>

                            </div>


                            <div class="col-md-6">

                                <small class="text-muted">
                                    Email
                                </small>

                                <div class="fw-semibold">

                                    <?= htmlspecialchars(
                                        $student[
                                            'guardian_email'
                                        ]
                                        ?? '-'
                                    ) ?>

                                </div>

                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </main>

    <?php require_once __DIR__ . '/../includes/footer.php'; ?>

</div>