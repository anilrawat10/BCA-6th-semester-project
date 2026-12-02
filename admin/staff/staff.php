<?php

require_once '../../config/config.php';
require_once '../includes/auth.php';

require_admin();

$page_title = 'Staff Management';

$search = trim($_GET['search'] ?? '');
$department = trim($_GET['department'] ?? '');
$status = trim($_GET['status'] ?? '');

$params = [];

$sql = "
    SELECT *
    FROM staff
    WHERE 1=1
";

if ($search !== '') {

    $sql .= "
        AND (
            full_name LIKE :search
            OR staff_code LIKE :search
            OR phone LIKE :search
            OR email LIKE :search
        )
    ";

    $params['search'] = '%' . $search . '%';
}

if ($department !== '') {

    $sql .= "
        AND department = :department
    ";

    $params['department'] = $department;
}

if ($status !== '') {

    $sql .= "
        AND status = :status
    ";

    $params['status'] = $status;
}

$sql .= "
    ORDER BY full_name ASC
";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);

$staff_members = $stmt->fetchAll();


$departments = $pdo
    ->query("
        SELECT DISTINCT department
        FROM staff
        WHERE department IS NOT NULL
          AND department <> ''
        ORDER BY department
    ")
    ->fetchAll(PDO::FETCH_COLUMN);


require_once '../../includes/header.php';
require_once '../../includes/navbar.php';
require_once '../../includes/admin-sidebar.php';

?>

<div class="main-content">

<div class="container-fluid py-4">

    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>

            <h2 class="fw-bold">

                <i class="fa-solid fa-users"></i>

                Staff Management

            </h2>

            <p class="text-muted mb-0">

                Manage teachers and other school staff.

            </p>

        </div>

        <div>

            <a href="salary.php"
               class="btn btn-outline-success me-2">

                <i class="fa-solid fa-money-bill-wave"></i>

                Salary

            </a>

            <a href="staff.php?action=add"
               class="btn btn-success">

                <i class="fa-solid fa-user-plus"></i>

                Add Staff

            </a>

        </div>

    </div>


    <?php if (function_exists('display_alerts')): ?>

        <?php display_alerts(); ?>

    <?php endif; ?>


    <?php if (($_GET['action'] ?? '') === 'add'): ?>

        <div class="card shadow-sm mb-4">

            <div class="card-header">

                <h5 class="mb-0">
                    Add Staff Member
                </h5>

            </div>

            <div class="card-body">

                <form method="POST"
                      action="staff-save.php">

                    <?= csrf_field(); ?>


                    <div class="row">

                        <div class="col-md-4 mb-3">

                            <label class="form-label">
                                Staff Code
                            </label>

                            <input type="text"
                                   name="staff_code"
                                   class="form-control"
                                   required>

                        </div>


                        <div class="col-md-8 mb-3">

                            <label class="form-label">
                                Full Name
                            </label>

                            <input type="text"
                                   name="full_name"
                                   class="form-control"
                                   maxlength="150"
                                   required>

                        </div>


                        <div class="col-md-4 mb-3">

                            <label class="form-label">
                                Gender
                            </label>

                            <select name="gender"
                                    class="form-select">

                                <option value="male">
                                    Male
                                </option>

                                <option value="female">
                                    Female
                                </option>

                                <option value="other">
                                    Other
                                </option>

                            </select>

                        </div>


                        <div class="col-md-4 mb-3">

                            <label class="form-label">
                                Phone
                            </label>

                            <input type="text"
                                   name="phone"
                                   class="form-control">

                        </div>


                        <div class="col-md-4 mb-3">

                            <label class="form-label">
                                Email
                            </label>

                            <input type="email"
                                   name="email"
                                   class="form-control">

                        </div>


                        <div class="col-md-6 mb-3">

                            <label class="form-label">
                                Department
                            </label>

                            <input type="text"
                                   name="department"
                                   class="form-control"
                                   placeholder="Administration / Teaching">

                        </div>


                        <div class="col-md-6 mb-3">

                            <label class="form-label">
                                Designation
                            </label>

                            <input type="text"
                                   name="designation"
                                   class="form-control"
                                   placeholder="Teacher / Accountant">

                        </div>


                        <div class="col-md-6 mb-3">

                            <label class="form-label">
                                Joining Date
                            </label>

                            <input type="date"
                                   name="joining_date"
                                   class="form-control"
                                   value="<?= date('Y-m-d'); ?>"
                                   required>

                        </div>


                        <div class="col-md-6 mb-3">

                            <label class="form-label">
                                Basic Salary
                            </label>

                            <input type="number"
                                   name="basic_salary"
                                   class="form-control"
                                   min="0"
                                   step="0.01"
                                   required>

                        </div>


                        <div class="col-md-12 mb-3">

                            <label class="form-label">
                                Address
                            </label>

                            <input type="text"
                                   name="address"
                                   class="form-control">

                        </div>

                    </div>


                    <button class="btn btn-success">

                        <i class="fa-solid fa-save"></i>

                        Save Staff

                    </button>

                    <a href="staff.php"
                       class="btn btn-secondary">

                        Cancel

                    </a>

                </form>

            </div>

        </div>

    <?php endif; ?>


    <!-- Search -->

    <div class="card shadow-sm mb-4">

        <div class="card-body">

            <form method="GET"
                  class="row g-3">

                <div class="col-md-4">

                    <input type="text"
                           name="search"
                           class="form-control"
                           placeholder="Search staff..."
                           value="<?= htmlspecialchars($search); ?>">

                </div>


                <div class="col-md-3">

                    <select name="department"
                            class="form-select">

                        <option value="">
                            All Departments
                        </option>

                        <?php foreach ($departments as $dept): ?>

                            <option value="<?= htmlspecialchars($dept); ?>"
                                <?= $department === $dept ? 'selected' : ''; ?>>

                                <?= htmlspecialchars($dept); ?>

                            </option>

                        <?php endforeach; ?>

                    </select>

                </div>


                <div class="col-md-3">

                    <select name="status"
                            class="form-select">

                        <option value="">
                            All Status
                        </option>

                        <option value="active"
                            <?= $status === 'active' ? 'selected' : ''; ?>>

                            Active

                        </option>

                        <option value="inactive"
                            <?= $status === 'inactive' ? 'selected' : ''; ?>>

                            Inactive

                        </option>

                    </select>

                </div>


                <div class="col-md-2">

                    <button class="btn btn-primary">

                        <i class="fa-solid fa-search"></i>

                        Search

                    </button>

                </div>

            </form>

        </div>

    </div>


    <!-- Staff Table -->

    <div class="card shadow-sm">

        <div class="card-header">

            <h5 class="mb-0">
                Staff Members
            </h5>

        </div>

        <div class="card-body p-0">

            <div class="table-responsive">

                <table class="table table-hover mb-0">

                    <thead>

                        <tr>

                            <th>#</th>
                            <th>Code</th>
                            <th>Name</th>
                            <th>Department</th>
                            <th>Designation</th>
                            <th>Phone</th>
                            <th>Salary</th>
                            <th>Status</th>
                            <th>Action</th>

                        </tr>

                    </thead>

                    <tbody>

                    <?php if (!$staff_members): ?>

                        <tr>

                            <td colspan="9"
                                class="text-center py-4">

                                No staff members found.

                            </td>

                        </tr>

                    <?php else: ?>

                        <?php foreach ($staff_members as $index => $staff): ?>

                            <tr>

                                <td>
                                    <?= $index + 1; ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($staff['staff_code']); ?>
                                </td>

                                <td class="fw-semibold">

                                    <?= htmlspecialchars($staff['full_name']); ?>

                                </td>

                                <td>

                                    <?= htmlspecialchars(
                                        $staff['department'] ?? '-'
                                    ); ?>

                                </td>

                                <td>

                                    <?= htmlspecialchars(
                                        $staff['designation'] ?? '-'
                                    ); ?>

                                </td>

                                <td>

                                    <?= htmlspecialchars(
                                        $staff['phone'] ?? '-'
                                    ); ?>

                                </td>

                                <td>

                                    Rs.
                                    <?= number_format(
                                        (float)$staff['basic_salary'],
                                        2
                                    ); ?>

                                </td>

                                <td>

                                    <?php if ($staff['status'] === 'active'): ?>

                                        <span class="badge bg-success">
                                            Active
                                        </span>

                                    <?php else: ?>

                                        <span class="badge bg-secondary">
                                            Inactive
                                        </span>

                                    <?php endif; ?>

                                </td>

                                <td>

                                    <a href="staff-delete.php?id=<?= (int)$staff['id']; ?>"
                                       class="btn btn-sm btn-outline-danger"
                                       onclick="return confirm('Deactivate this staff member?');">

                                        <i class="fa-solid fa-user-slash"></i>

                                    </a>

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

</div>

<?php require_once '../../includes/footer.php'; ?>