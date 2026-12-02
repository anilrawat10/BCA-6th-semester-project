<?php

require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/../config/config.php';

require_admin();

$page_title = 'Student Management';
$page_subtitle = 'Manage student records, admissions and student information';

require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/admin-sidebar.php';


// ------------------------------------------------------------
// Search / Filters
// ------------------------------------------------------------

$search = trim($_GET['search'] ?? '');
$class_id = (int) ($_GET['class_id'] ?? 0);
$status = trim($_GET['status'] ?? '');
$gender = trim($_GET['gender'] ?? '');

$page = max(1, (int) ($_GET['page'] ?? 1));

$per_page = 10;

$offset = ($page - 1) * $per_page;


// ------------------------------------------------------------
// Classes
// ------------------------------------------------------------

$classStmt = $pdo->query("
    SELECT id, name
    FROM classes
    ORDER BY name
");

$classes = $classStmt->fetchAll();


// ------------------------------------------------------------
// Build WHERE
// ------------------------------------------------------------

$where = [];
$params = [];

if ($search !== '') {

    $where[] = "
        (
            s.student_id LIKE :search
            OR s.admission_no LIKE :search
            OR s.name LIKE :search
            OR s.phone LIKE :search
            OR s.email LIKE :search
        )
    ";

    $params[':search'] = '%' . $search . '%';
}


if ($class_id > 0) {

    $where[] = "s.class_id = :class_id";

    $params[':class_id'] = $class_id;
}


if ($status !== '') {

    $where[] = "s.status = :status";

    $params[':status'] = $status;
}


if ($gender !== '') {

    $where[] = "s.gender = :gender";

    $params[':gender'] = $gender;
}


$whereSql = '';

if (!empty($where)) {

    $whereSql = 'WHERE ' . implode(' AND ', $where);
}


// ------------------------------------------------------------
// Count
// ------------------------------------------------------------

$countSql = "
    SELECT COUNT(*)
    FROM students s
    $whereSql
";

$countStmt = $pdo->prepare($countSql);

$countStmt->execute($params);

$total_students = (int) $countStmt->fetchColumn();

$total_pages = max(
    1,
    (int) ceil($total_students / $per_page)
);


// ------------------------------------------------------------
// Students
// ------------------------------------------------------------

$sql = "
    SELECT
        s.id,
        s.student_id,
        s.admission_no,
        s.name,
        s.gender,
        s.dob,
        s.phone,
        s.email,
        s.photo,
        s.status,
        c.name AS class_name

    FROM students s

    LEFT JOIN classes c
        ON c.id = s.class_id

    $whereSql

    ORDER BY s.id DESC

    LIMIT :limit OFFSET :offset
";

$stmt = $pdo->prepare($sql);

foreach ($params as $key => $value) {

    $stmt->bindValue(
        $key,
        $value
    );
}

$stmt->bindValue(
    ':limit',
    $per_page,
    PDO::PARAM_INT
);

$stmt->bindValue(
    ':offset',
    $offset,
    PDO::PARAM_INT
);

$stmt->execute();

$students = $stmt->fetchAll();

?>

<div class="main-content">

    <?php
    require_once __DIR__ . '/../includes/navbar.php';
    ?>

    <main class="page-content">

        <div class="d-flex justify-content-between align-items-center mb-4">

            <div>

                <h2 class="mb-1">
                    Student Management
                </h2>

                <p class="text-muted mb-0">
                    Manage all Gyan Kendra student records.
                </p>

            </div>

            <a
                href="student-add.php"
                class="btn btn-primary"
            >

                <i class="fa-solid fa-user-plus me-2"></i>

                Add Student

            </a>

        </div>


        <?php
        require_once __DIR__ . '/../includes/alerts.php';
        ?>


        <!-- Search / Filters -->

        <div class="card mb-4">

            <div class="card-body">

                <form method="GET">

                    <div class="row g-3">

                        <div class="col-lg-4">

                            <label class="form-label">
                                Search
                            </label>

                            <input
                                type="text"
                                name="search"
                                class="form-control"
                                placeholder="Name, ID, phone or email"
                                value="<?= htmlspecialchars($search) ?>"
                            >

                        </div>


                        <div class="col-lg-2">

                            <label class="form-label">
                                Class
                            </label>

                            <select
                                name="class_id"
                                class="form-select"
                            >

                                <option value="">
                                    All Classes
                                </option>

                                <?php foreach ($classes as $class): ?>

                                    <option
                                        value="<?= (int) $class['id'] ?>"
                                        <?= $class_id === (int) $class['id']
                                            ? 'selected'
                                            : '' ?>
                                    >

                                        <?= htmlspecialchars($class['name']) ?>

                                    </option>

                                <?php endforeach; ?>

                            </select>

                        </div>


                        <div class="col-lg-2">

                            <label class="form-label">
                                Gender
                            </label>

                            <select
                                name="gender"
                                class="form-select"
                            >

                                <option value="">
                                    All
                                </option>

                                <option
                                    value="Male"
                                    <?= $gender === 'Male'
                                        ? 'selected'
                                        : '' ?>
                                >
                                    Male
                                </option>

                                <option
                                    value="Female"
                                    <?= $gender === 'Female'
                                        ? 'selected'
                                        : '' ?>
                                >
                                    Female
                                </option>

                                <option
                                    value="Other"
                                    <?= $gender === 'Other'
                                        ? 'selected'
                                        : '' ?>
                                >
                                    Other
                                </option>

                            </select>

                        </div>


                        <div class="col-lg-2">

                            <label class="form-label">
                                Status
                            </label>

                            <select
                                name="status"
                                class="form-select"
                            >

                                <option value="">
                                    All
                                </option>

                                <option
                                    value="active"
                                    <?= $status === 'active'
                                        ? 'selected'
                                        : '' ?>
                                >
                                    Active
                                </option>

                                <option
                                    value="inactive"
                                    <?= $status === 'inactive'
                                        ? 'selected'
                                        : '' ?>
                                >
                                    Inactive
                                </option>

                                <option
                                    value="blocked"
                                    <?= $status === 'blocked'
                                        ? 'selected'
                                        : '' ?>
                                >
                                    Blocked
                                </option>

                            </select>

                        </div>


                        <div class="col-lg-2 d-flex align-items-end">

                            <button
                                type="submit"
                                class="btn btn-primary w-100"
                            >

                                <i class="fa-solid fa-filter me-2"></i>

                                Filter

                            </button>

                        </div>

                    </div>

                </form>

            </div>

        </div>


        <!-- Student Table -->

        <div class="card">

            <div class="card-header d-flex justify-content-between">

                <span>

                    <i class="fa-solid fa-users me-2"></i>

                    Students

                </span>

                <span class="text-muted">

                    <?= number_format($total_students) ?>
                    student(s)

                </span>

            </div>


            <div class="table-responsive">

                <table class="table align-middle mb-0">

                    <thead>

                    <tr>

                        <th>Student</th>
                        <th>Admission No.</th>
                        <th>Class</th>
                        <th>Gender</th>
                        <th>Contact</th>
                        <th>Status</th>
                        <th class="text-end">Actions</th>

                    </tr>

                    </thead>


                    <tbody>

                    <?php if (empty($students)): ?>

                        <tr>

                            <td
                                colspan="7"
                                class="text-center py-5 text-muted"
                            >

                                <i
                                    class="
                                        fa-solid
                                        fa-user-slash
                                        fa-2x
                                        mb-2
                                    "
                                ></i>

                                <div>
                                    No students found.
                                </div>

                            </td>

                        </tr>

                    <?php else: ?>


                        <?php foreach ($students as $student): ?>

                            <tr>

                                <td>

                                    <div class="d-flex align-items-center gap-3">

                                        <?php if (!empty($student['photo'])): ?>

                                            <img
                                                src="../uploads/students/<?= htmlspecialchars($student['photo']) ?>"
                                                alt="Student"
                                                width="42"
                                                height="42"
                                                class="rounded-circle"
                                                style="object-fit:cover;"
                                            >

                                        <?php else: ?>

                                            <div
                                                class="
                                                    rounded-circle
                                                    bg-light
                                                    d-flex
                                                    align-items-center
                                                    justify-content-center
                                                "
                                                style="
                                                    width:42px;
                                                    height:42px;
                                                "
                                            >

                                                <i class="fa-solid fa-user"></i>

                                            </div>

                                        <?php endif; ?>


                                        <div>

                                            <div class="fw-semibold">

                                                <?= htmlspecialchars(
                                                    $student['name']
                                                ) ?>

                                            </div>

                                            <small class="text-muted">

                                                <?= htmlspecialchars(
                                                    $student['student_id']
                                                ) ?>

                                            </small>

                                        </div>

                                    </div>

                                </td>


                                <td>

                                    <?= htmlspecialchars(
                                        $student['admission_no']
                                    ) ?>

                                </td>


                                <td>

                                    <?= htmlspecialchars(
                                        $student['class_name']
                                        ?? 'Not Assigned'
                                    ) ?>

                                </td>


                                <td>

                                    <?= htmlspecialchars(
                                        $student['gender']
                                    ) ?>

                                </td>


                                <td>

                                    <div>
                                        <?= htmlspecialchars(
                                            $student['phone']
                                        ) ?>
                                    </div>

                                    <?php if (!empty($student['email'])): ?>

                                        <small class="text-muted">

                                            <?= htmlspecialchars(
                                                $student['email']
                                            ) ?>

                                        </small>

                                    <?php endif; ?>

                                </td>


                                <td>

                                    <?php

                                    $badgeClass = match (
                                        $student['status']
                                    ) {

                                        'active' =>
                                            'bg-success',

                                        'inactive' =>
                                            'bg-secondary',

                                        'blocked' =>
                                            'bg-danger',

                                        default =>
                                            'bg-secondary'

                                    };

                                    ?>

                                    <span
                                        class="badge <?= $badgeClass ?>"
                                    >

                                        <?= htmlspecialchars(
                                            ucfirst(
                                                $student['status']
                                            )
                                        ) ?>

                                    </span>

                                </td>


                                <td class="text-end">

                                    <div class="dropdown">

                                        <button
                                            class="
                                                btn
                                                btn-sm
                                                btn-light
                                            "
                                            data-bs-toggle="dropdown"
                                        >

                                            <i
                                                class="
                                                    fa-solid
                                                    fa-ellipsis-vertical
                                                "
                                            ></i>

                                        </button>


                                        <ul
                                            class="
                                                dropdown-menu
                                                dropdown-menu-end
                                            "
                                        >

                                            <li>

                                                <a
                                                    class="dropdown-item"
                                                    href="student-view.php?id=<?= (int) $student['id'] ?>"
                                                >

                                                    <i
                                                        class="
                                                            fa-solid
                                                            fa-eye
                                                            me-2
                                                        "
                                                    ></i>

                                                    View

                                                </a>

                                            </li>


                                            <li>

                                                <a
                                                    class="dropdown-item"
                                                    href="student-edit.php?id=<?= (int) $student['id'] ?>"
                                                >

                                                    <i
                                                        class="
                                                            fa-solid
                                                            fa-pen
                                                            me-2
                                                        "
                                                    ></i>

                                                    Edit

                                                </a>

                                            </li>


                                            <?php if (
                                                $student['status']
                                                === 'active'
                                            ): ?>

                                                <li>

                                                    <hr
                                                        class="dropdown-divider"
                                                    >

                                                </li>

                                                <li>

                                                    <form
                                                        method="POST"
                                                        action="student-delete.php"
                                                        onsubmit="
                                                            return confirm(
                                                                'Deactivate this student?'
                                                            );
                                                        "
                                                    >

                                                        <?= csrf_field() ?>

                                                        <input
                                                            type="hidden"
                                                            name="id"
                                                            value="<?= (int) $student['id'] ?>"
                                                        >

                                                        <button
                                                            type="submit"
                                                            class="
                                                                dropdown-item
                                                                text-danger
                                                            "
                                                        >

                                                            <i
                                                                class="
                                                                    fa-solid
                                                                    fa-user-slash
                                                                    me-2
                                                                "
                                                            ></i>

                                                            Deactivate

                                                        </button>

                                                    </form>

                                                </li>

                                            <?php endif; ?>

                                        </ul>

                                    </div>

                                </td>

                            </tr>

                        <?php endforeach; ?>


                    <?php endif; ?>

                    </tbody>

                </table>

            </div>


            <!-- Pagination -->

            <?php if ($total_pages > 1): ?>

                <div class="card-body border-top">

                    <nav>

                        <ul
                            class="
                                pagination
                                justify-content-center
                                mb-0
                            "
                        >

                            <?php for (
                                $i = 1;
                                $i <= $total_pages;
                                $i++
                            ): ?>

                                <?php

                                $query = http_build_query([
                                    'search' => $search,
                                    'class_id' => $class_id,
                                    'status' => $status,
                                    'gender' => $gender,
                                    'page' => $i
                                ]);

                                ?>

                                <li
                                    class="
                                        page-item
                                        <?= $page === $i
                                            ? 'active'
                                            : '' ?>
                                    "
                                >

                                    <a
                                        class="page-link"
                                        href="?<?= htmlspecialchars($query) ?>"
                                    >

                                        <?= $i ?>

                                    </a>

                                </li>

                            <?php endfor; ?>

                        </ul>

                    </nav>

                </div>

            <?php endif; ?>

        </div>

    </main>

    <?php
    require_once __DIR__ . '/../includes/footer.php';
    ?>

</div>