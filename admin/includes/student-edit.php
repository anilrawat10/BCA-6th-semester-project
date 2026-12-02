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
    SELECT *
    FROM students
    WHERE id = :id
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


$stmt = $pdo->query("
    SELECT id, name
    FROM classes
    ORDER BY name
");

$classes =
    $stmt->fetchAll();


$page_title =
    'Edit Student';

$page_subtitle =
    'Update student information';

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
                    Edit Student
                </h2>

                <p class="text-muted mb-0">

                    <?= htmlspecialchars(
                        $student['name']
                    ) ?>

                </p>

            </div>


            <a
                href="student-view.php?id=<?= (int) $student['id'] ?>"
                class="btn btn-light"
            >

                <i class="fa-solid fa-arrow-left me-2"></i>

                Back

            </a>

        </div>


        <form
            method="POST"
            action="student-update.php"
            enctype="multipart/form-data"
        >

            <?= csrf_field() ?>

            <input
                type="hidden"
                name="id"
                value="<?= (int) $student['id'] ?>"
            >


            <div class="card mb-4">

                <div class="card-header">
                    Personal Information
                </div>


                <div class="card-body">

                    <div class="row g-3">


                        <div class="col-md-6">

                            <label class="form-label">
                                Full Name *
                            </label>

                            <input
                                type="text"
                                name="name"
                                class="form-control"
                                required
                                value="<?= htmlspecialchars(
                                    $student['name']
                                ) ?>"
                            >

                        </div>


                        <div class="col-md-3">

                            <label class="form-label">
                                Gender *
                            </label>

                            <select
                                name="gender"
                                class="form-select"
                                required
                            >

                                <?php foreach (
                                    [
                                        'Male',
                                        'Female',
                                        'Other'
                                    ]
                                    as $gender
                                ): ?>

                                    <option
                                        value="<?= $gender ?>"
                                        <?= $student['gender']
                                            === $gender
                                                ? 'selected'
                                                : '' ?>
                                    >

                                        <?= $gender ?>

                                    </option>

                                <?php endforeach; ?>

                            </select>

                        </div>


                        <div class="col-md-3">

                            <label class="form-label">
                                Date of Birth
                            </label>

                            <input
                                type="date"
                                name="dob"
                                class="form-control"
                                value="<?= htmlspecialchars(
                                    $student['dob'] ?? ''
                                ) ?>"
                            >

                        </div>


                        <div class="col-md-6">

                            <label class="form-label">
                                Phone *
                            </label>

                            <input
                                type="tel"
                                name="phone"
                                class="form-control"
                                required
                                value="<?= htmlspecialchars(
                                    $student['phone']
                                ) ?>"
                            >

                        </div>


                        <div class="col-md-6">

                            <label class="form-label">
                                Email
                            </label>

                            <input
                                type="email"
                                name="email"
                                class="form-control"
                                value="<?= htmlspecialchars(
                                    $student['email'] ?? ''
                                ) ?>"
                            >

                        </div>


                        <div class="col-12">

                            <label class="form-label">
                                Address
                            </label>

                            <textarea
                                name="address"
                                class="form-control"
                                rows="3"
                            ><?= htmlspecialchars(
                                $student['address'] ?? ''
                            ) ?></textarea>

                        </div>

                    </div>

                </div>

            </div>


            <div class="card mb-4">

                <div class="card-header">
                    Academic Information
                </div>


                <div class="card-body">

                    <div class="row g-3">


                        <div class="col-md-4">

                            <label class="form-label">
                                Student ID
                            </label>

                            <input
                                type="text"
                                class="form-control"
                                value="<?= htmlspecialchars(
                                    $student['student_id']
                                ) ?>"
                                readonly
                            >

                        </div>


                        <div class="col-md-4">

                            <label class="form-label">
                                Admission Number
                            </label>

                            <input
                                type="text"
                                name="admission_no"
                                class="form-control"
                                required
                                value="<?= htmlspecialchars(
                                    $student['admission_no']
                                ) ?>"
                            >

                        </div>


                        <div class="col-md-4">

                            <label class="form-label">
                                Admission Date
                            </label>

                            <input
                                type="date"
                                name="admission_date"
                                class="form-control"
                                required
                                value="<?= htmlspecialchars(
                                    $student[
                                        'admission_date'
                                    ]
                                ) ?>"
                            >

                        </div>


                        <div class="col-md-4">

                            <label class="form-label">
                                Class
                            </label>

                            <select
                                name="class_id"
                                class="form-select"
                                required
                            >

                                <?php foreach (
                                    $classes
                                    as $class
                                ): ?>

                                    <option
                                        value="<?= (int) $class['id'] ?>"
                                        <?= (int) $student['class_id']
                                            === (int) $class['id']
                                                ? 'selected'
                                                : '' ?>
                                    >

                                        <?= htmlspecialchars(
                                            $class['name']
                                        ) ?>

                                    </option>

                                <?php endforeach; ?>

                            </select>

                        </div>


                        <div class="col-md-4">

                            <label class="form-label">
                                Section
                            </label>

                            <input
                                type="text"
                                name="section"
                                class="form-control"
                                value="<?= htmlspecialchars(
                                    $student['section'] ?? ''
                                ) ?>"
                            >

                        </div>


                        <div class="col-md-4">

                            <label class="form-label">
                                Status
                            </label>

                            <select
                                name="status"
                                class="form-select"
                            >

                                <?php foreach (
                                    [
                                        'active',
                                        'inactive',
                                        'blocked'
                                    ]
                                    as $status
                                ): ?>

                                    <option
                                        value="<?= $status ?>"
                                        <?= $student['status']
                                            === $status
                                                ? 'selected'
                                                : '' ?>
                                    >

                                        <?= ucfirst($status) ?>

                                    </option>

                                <?php endforeach; ?>

                            </select>

                        </div>

                    </div>

                </div>

            </div>


            <div class="card mb-4">

                <div class="card-header">
                    Guardian Information
                </div>


                <div class="card-body">

                    <div class="row g-3">


                        <div class="col-md-6">

                            <label class="form-label">
                                Guardian Name *
                            </label>

                            <input
                                type="text"
                                name="guardian_name"
                                class="form-control"
                                required
                                value="<?= htmlspecialchars(
                                    $student[
                                        'guardian_name'
                                    ]
                                ) ?>"
                            >

                        </div>


                        <div class="col-md-6">

                            <label class="form-label">
                                Guardian Phone *
                            </label>

                            <input
                                type="tel"
                                name="guardian_phone"
                                class="form-control"
                                required
                                value="<?= htmlspecialchars(
                                    $student[
                                        'guardian_phone'
                                    ]
                                ) ?>"
                            >

                        </div>


                        <div class="col-md-6">

                            <label class="form-label">
                                Guardian Email
                            </label>

                            <input
                                type="email"
                                name="guardian_email"
                                class="form-control"
                                value="<?= htmlspecialchars(
                                    $student[
                                        'guardian_email'
                                    ] ?? ''
                                ) ?>"
                            >

                        </div>


                        <div class="col-md-6">

                            <label class="form-label">
                                Relationship
                            </label>

                            <input
                                type="text"
                                name="guardian_relation"
                                class="form-control"
                                value="<?= htmlspecialchars(
                                    $student[
                                        'guardian_relation'
                                    ] ?? ''
                                ) ?>"
                            >

                        </div>

                    </div>

                </div>

            </div>


            <div class="card mb-4">

                <div class="card-header">
                    Student Photo
                </div>


                <div class="card-body">

                    <?php if (!empty($student['photo'])): ?>

                        <img
                            src="../uploads/students/<?= htmlspecialchars($student['photo']) ?>"
                            width="100"
                            height="100"
                            class="rounded-circle mb-3"
                            style="object-fit:cover;"
                        >

                    <?php endif; ?>


                    <input
                        type="file"
                        name="photo"
                        class="form-control"
                        accept=".jpg,.jpeg,.png"
                    >

                    <small class="text-muted">

                        Leave empty to keep the current photo.

                    </small>

                </div>

            </div>


            <div class="text-end">

                <button
                    type="submit"
                    class="btn btn-primary"
                >

                    <i class="fa-solid fa-save me-2"></i>

                    Update Student

                </button>

            </div>

        </form>

    </main>

    <?php require_once __DIR__ . '/../includes/footer.php'; ?>

</div>