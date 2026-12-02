<?php

require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/../config/config.php';

require_admin();

$page_title = 'Assign Fee';
$page_subtitle = 'Assign a fee to a student';

$stmt = $pdo->query("
    SELECT
        s.id,
        s.student_id,
        s.name,
        c.name AS class_name

    FROM students s

    LEFT JOIN classes c
        ON c.id = s.class_id

    WHERE s.status = 'active'

    ORDER BY s.name
");

$students = $stmt->fetchAll();

require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/admin-sidebar.php';

?>

<div class="main-content">

    <?php require_once __DIR__ . '/../includes/navbar.php'; ?>

    <main class="page-content">

        <?php require_once __DIR__ . '/../includes/alerts.php'; ?>

        <div class="d-flex justify-content-between align-items-center mb-4">

            <div>

                <h2>
                    Assign Fee
                </h2>

                <p class="text-muted">
                    Add a fee to a student's account.
                </p>

            </div>

            <a
                href="fees.php"
                class="btn btn-light"
            >
                <i class="fa-solid fa-arrow-left me-2"></i>
                Back
            </a>

        </div>


        <form
            method="POST"
            action="fee-save.php"
        >

            <?= csrf_field() ?>

            <div class="card">

                <div class="card-body">

                    <div class="row g-4">

                        <div class="col-md-6">

                            <label class="form-label">
                                Student
                                <span class="text-danger">*</span>
                            </label>

                            <select
                                name="student_id"
                                class="form-select"
                                required
                            >

                                <option value="">
                                    Select Student
                                </option>

                                <?php foreach ($students as $student): ?>

                                    <option
                                        value="<?= (int) $student['id'] ?>"
                                    >

                                        <?= htmlspecialchars(
                                            $student['name']
                                        ) ?>

                                        -
                                        <?= htmlspecialchars(
                                            $student['student_id']
                                        ) ?>

                                        (<?= htmlspecialchars(
                                            $student['class_name']
                                            ?? '-'
                                        ) ?>)

                                    </option>

                                <?php endforeach; ?>

                            </select>

                        </div>


                        <div class="col-md-6">

                            <label class="form-label">
                                Fee Type
                                <span class="text-danger">*</span>
                            </label>

                            <select
                                name="fee_type"
                                class="form-select"
                                required
                            >

                                <option value="">
                                    Select Fee Type
                                </option>

                                <option value="Tuition Fee">
                                    Tuition Fee
                                </option>

                                <option value="Admission Fee">
                                    Admission Fee
                                </option>

                                <option value="Exam Fee">
                                    Exam Fee
                                </option>

                                <option value="Library Fee">
                                    Library Fee
                                </option>

                                <option value="Transport Fee">
                                    Transport Fee
                                </option>

                                <option value="Computer Fee">
                                    Computer Fee
                                </option>

                                <option value="Other">
                                    Other
                                </option>

                            </select>

                        </div>


                        <div class="col-md-4">

                            <label class="form-label">
                                Amount
                                <span class="text-danger">*</span>
                            </label>

                            <input
                                type="number"
                                name="amount"
                                class="form-control"
                                min="0.01"
                                step="0.01"
                                required
                            >

                        </div>


                        <div class="col-md-4">

                            <label class="form-label">
                                Due Date
                            </label>

                            <input
                                type="date"
                                name="due_date"
                                class="form-control"
                            >

                        </div>


                        <div class="col-md-4">

                            <label class="form-label">
                                Academic Session
                            </label>

                            <input
                                type="text"
                                name="academic_session"
                                class="form-control"
                                placeholder="2083/84"
                            >

                        </div>


                        <div class="col-12">

                            <label class="form-label">
                                Description
                            </label>

                            <textarea
                                name="description"
                                class="form-control"
                                rows="3"
                                maxlength="500"
                            ></textarea>

                        </div>

                    </div>

                </div>

                <div class="card-footer text-end">

                    <button
                        type="submit"
                        class="btn btn-primary"
                    >

                        <i class="fa-solid fa-save me-2"></i>

                        Assign Fee

                    </button>

                </div>

            </div>

        </form>

    </main>

    <?php require_once __DIR__ . '/../includes/footer.php'; ?>

</div>