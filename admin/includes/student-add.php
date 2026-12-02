<?php

require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/../config/config.php';

require_admin();

$page_title = 'Add Student';
$page_subtitle = 'Create a new student record';

require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/admin-sidebar.php';


// Classes

$stmt = $pdo->query("
    SELECT id, name
    FROM classes
    ORDER BY name
");

$classes = $stmt->fetchAll();

?>

<div class="main-content">

    <?php require_once __DIR__ . '/../includes/navbar.php'; ?>

    <main class="page-content">

        <div class="d-flex justify-content-between align-items-center mb-4">

            <div>

                <h2 class="mb-1">
                    Add Student
                </h2>

                <p class="text-muted mb-0">
                    Enter student admission information.
                </p>

            </div>

            <a
                href="students.php"
                class="btn btn-light"
            >

                <i class="fa-solid fa-arrow-left me-2"></i>

                Back

            </a>

        </div>


        <?php require_once __DIR__ . '/../includes/alerts.php'; ?>


        <form
            method="POST"
            action="student-save.php"
            enctype="multipart/form-data"
        >

            <?= csrf_field() ?>

            <input
                type="hidden"
                name="action"
                value="create"
            >


            <!-- Personal Information -->

            <div class="card mb-4">

                <div class="card-header">

                    <i
                        class="fa-solid fa-user me-2"
                    ></i>

                    Personal Information

                </div>


                <div class="card-body">

                    <div class="row g-3">


                        <div class="col-md-6">

                            <label class="form-label">
                                Full Name
                                <span class="text-danger">*</span>
                            </label>

                            <input
                                type="text"
                                name="name"
                                class="form-control"
                                required
                                maxlength="150"
                            >

                        </div>


                        <div class="col-md-3">

                            <label class="form-label">
                                Gender
                                <span class="text-danger">*</span>
                            </label>

                            <select
                                name="gender"
                                class="form-select"
                                required
                            >

                                <option value="">
                                    Select
                                </option>

                                <option value="Male">
                                    Male
                                </option>

                                <option value="Female">
                                    Female
                                </option>

                                <option value="Other">
                                    Other
                                </option>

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
                            >

                        </div>


                        <div class="col-md-6">

                            <label class="form-label">
                                Phone
                                <span class="text-danger">*</span>
                            </label>

                            <input
                                type="tel"
                                name="phone"
                                class="form-control"
                                required
                                maxlength="20"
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
                                maxlength="150"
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
                                maxlength="500"
                            ></textarea>

                        </div>

                    </div>

                </div>

            </div>


            <!-- Academic Information -->

            <div class="card mb-4">

                <div class="card-header">

                    <i
                        class="fa-solid fa-school me-2"
                    ></i>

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
                                name="student_id"
                                class="form-control"
                                maxlength="50"
                                placeholder="Leave blank for automatic ID"
                            >

                        </div>


                        <div class="col-md-4">

                            <label class="form-label">
                                Admission Number
                                <span class="text-danger">*</span>
                            </label>

                            <input
                                type="text"
                                name="admission_no"
                                class="form-control"
                                required
                                maxlength="50"
                            >

                        </div>


                        <div class="col-md-4">

                            <label class="form-label">
                                Admission Date
                                <span class="text-danger">*</span>
                            </label>

                            <input
                                type="date"
                                name="admission_date"
                                class="form-control"
                                required
                                value="<?= date('Y-m-d') ?>"
                            >

                        </div>


                        <div class="col-md-6">

                            <label class="form-label">
                                Class
                                <span class="text-danger">*</span>
                            </label>

                            <select
                                name="class_id"
                                class="form-select"
                                required
                            >

                                <option value="">
                                    Select Class
                                </option>

                                <?php foreach ($classes as $class): ?>

                                    <option
                                        value="<?= (int) $class['id'] ?>"
                                    >

                                        <?= htmlspecialchars(
                                            $class['name']
                                        ) ?>

                                    </option>

                                <?php endforeach; ?>

                            </select>

                        </div>


                        <div class="col-md-6">

                            <label class="form-label">
                                Section
                            </label>

                            <input
                                type="text"
                                name="section"
                                class="form-control"
                                maxlength="20"
                                placeholder="Example: A"
                            >

                        </div>


                        <div class="col-md-6">

                            <label class="form-label">
                                Status
                            </label>

                            <select
                                name="status"
                                class="form-select"
                            >

                                <option value="active">
                                    Active
                                </option>

                                <option value="inactive">
                                    Inactive
                                </option>

                            </select>

                        </div>

                    </div>

                </div>

            </div>


            <!-- Guardian Information -->

            <div class="card mb-4">

                <div class="card-header">

                    <i
                        class="fa-solid fa-people-roof me-2"
                    ></i>

                    Guardian Information

                </div>


                <div class="card-body">

                    <div class="row g-3">


                        <div class="col-md-6">

                            <label class="form-label">
                                Guardian Name
                                <span class="text-danger">*</span>
                            </label>

                            <input
                                type="text"
                                name="guardian_name"
                                class="form-control"
                                required
                                maxlength="150"
                            >

                        </div>


                        <div class="col-md-6">

                            <label class="form-label">
                                Guardian Phone
                                <span class="text-danger">*</span>
                            </label>

                            <input
                                type="tel"
                                name="guardian_phone"
                                class="form-control"
                                required
                                maxlength="20"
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
                                maxlength="150"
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
                                maxlength="50"
                                placeholder="Father, Mother, Brother..."
                            >

                        </div>

                    </div>

                </div>

            </div>


            <!-- Photo -->

            <div class="card mb-4">

                <div class="card-header">

                    <i
                        class="fa-solid fa-camera me-2"
                    ></i>

                    Student Photo

                </div>


                <div class="card-body">

                    <label class="form-label">
                        Photo
                    </label>

                    <input
                        type="file"
                        name="photo"
                        class="form-control"
                        accept=".jpg,.jpeg,.png"
                    >

                    <small class="text-muted">

                        JPG, JPEG or PNG.
                        Maximum 5MB.

                    </small>

                </div>

            </div>


            <!-- Submit -->

            <div class="d-flex justify-content-end gap-2">

                <a
                    href="students.php"
                    class="btn btn-light"
                >

                    Cancel

                </a>


                <button
                    type="submit"
                    class="btn btn-primary"
                >

                    <i
                        class="fa-solid fa-save me-2"
                    ></i>

                    Save Student

                </button>

            </div>

        </form>

    </main>

    <?php require_once __DIR__ . '/../includes/footer.php'; ?>

</div>