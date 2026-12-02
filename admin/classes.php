<?php

require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/../config/config.php';

require_admin();


if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (!verify_csrf_token(
        $_POST['csrf_token'] ?? ''
    )) {

        $_SESSION['error'] =
            'Invalid security token.';

        header('Location: classes.php');
        exit;
    }


    $name =
        trim($_POST['name'] ?? '');

    $section =
        trim($_POST['section'] ?? '');

    $academicSession =
        trim(
            $_POST['academic_session']
            ?? ''
        );


    if ($name === '') {

        $_SESSION['error'] =
            'Class name is required.';

        header('Location: classes.php');
        exit;
    }


    try {

        $stmt = $pdo->prepare("
            INSERT INTO classes
            (
                name,
                section,
                academic_session,
                status
            )

            VALUES
            (
                :name,
                :section,
                :academic_session,
                'active'
            )
        ");

        $stmt->execute([

            ':name' =>
                $name,

            ':section' =>
                $section !== ''
                    ? $section
                    : null,

            ':academic_session' =>
                $academicSession !== ''
                    ? $academicSession
                    : null
        ]);


        $_SESSION['success'] =
            'Class added successfully.';

    } catch (Throwable $e) {

        error_log(
            'Class insert error: ' .
            $e->getMessage()
        );

        $_SESSION['error'] =
            'Unable to add class.';
    }


    header('Location: classes.php');
    exit;
}


$stmt = $pdo->query("
    SELECT *

    FROM classes

    ORDER BY
        name ASC,
        section ASC
");

$classes =
    $stmt->fetchAll();


$page_title =
    'Classes';

$page_subtitle =
    'Manage academic classes';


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
            Classes
        </h2>

        <p class="text-muted">
            Manage classes and sections.
        </p>

    </div>

</div>


<div class="row g-4">


<!-- Add Class -->

<div class="col-lg-4">

<div class="card">

<div class="card-header">
    Add Class
</div>

<div class="card-body">

<form method="POST">

<?= csrf_field() ?>


<div class="mb-3">

<label class="form-label">
    Class Name
</label>

<input
    type="text"
    name="name"
    class="form-control"
    placeholder="Class 10"
    required
>

</div>


<div class="mb-3">

<label class="form-label">
    Section
</label>

<input
    type="text"
    name="section"
    class="form-control"
    placeholder="A"
>

</div>


<div class="mb-3">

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


<button
    type="submit"
    class="btn btn-success w-100"
>

<i class="fa-solid fa-plus me-2"></i>

Add Class

</button>

</form>

</div>

</div>

</div>


<!-- Class List -->

<div class="col-lg-8">

<div class="card">

<div class="card-header">
    Class List
</div>


<div class="table-responsive">

<table class="table align-middle mb-0">

<thead>

<tr>

<th>Class</th>
<th>Section</th>
<th>Session</th>
<th>Status</th>

</tr>

</thead>


<tbody>

<?php foreach ($classes as $class): ?>

<tr>

<td>
    <?= htmlspecialchars(
        $class['name']
    ) ?>
</td>

<td>
    <?= htmlspecialchars(
        $class['section'] ?? '-'
    ) ?>
</td>

<td>
    <?= htmlspecialchars(
        $class['academic_session'] ?? '-'
    ) ?>
</td>

<td>

<span class="badge
    <?= $class['status'] === 'active'
        ? 'bg-success'
        : 'bg-secondary'
    ?>
">

<?= htmlspecialchars(
    ucfirst($class['status'])
) ?>

</span>

</td>

</tr>

<?php endforeach; ?>

</tbody>

</table>

</div>

</div>

</div>

</div>

</main>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>

</div>