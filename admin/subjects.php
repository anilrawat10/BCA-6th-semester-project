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

        header('Location: subjects.php');
        exit;
    }


    $name =
        trim($_POST['name'] ?? '');

    $code =
        strtoupper(
            trim($_POST['code'] ?? '')
        );

    $description =
        trim(
            $_POST['description']
            ?? ''
        );


    if ($name === '') {

        $_SESSION['error'] =
            'Subject name is required.';

        header('Location: subjects.php');
        exit;
    }


    try {

        $stmt = $pdo->prepare("
            INSERT INTO subjects
            (
                name,
                code,
                description,
                status
            )

            VALUES
            (
                :name,
                :code,
                :description,
                'active'
            )
        ");

        $stmt->execute([

            ':name' =>
                $name,

            ':code' =>
                $code !== ''
                    ? $code
                    : null,

            ':description' =>
                $description !== ''
                    ? $description
                    : null
        ]);


        $_SESSION['success'] =
            'Subject added successfully.';

    } catch (Throwable $e) {

        error_log(
            'Subject insert error: ' .
            $e->getMessage()
        );

        $_SESSION['error'] =
            'Unable to add subject.';
    }


    header('Location: subjects.php');
    exit;
}


$stmt = $pdo->query("
    SELECT *

    FROM subjects

    ORDER BY name ASC
");

$subjects =
    $stmt->fetchAll();


$page_title =
    'Subjects';

$page_subtitle =
    'Manage academic subjects';


require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/admin-sidebar.php';

?>

<div class="main-content">

<?php require_once __DIR__ . '/../includes/navbar.php'; ?>

<main class="page-content">

<?php require_once __DIR__ . '/../includes/alerts.php'; ?>


<div class="row g-4">


<div class="col-lg-4">

<div class="card">

<div class="card-header">
    Add Subject
</div>

<div class="card-body">

<form method="POST">

<?= csrf_field() ?>


<div class="mb-3">

<label class="form-label">
    Subject Name
</label>

<input
    type="text"
    name="name"
    class="form-control"
    placeholder="Mathematics"
    required
>

</div>


<div class="mb-3">

<label class="form-label">
    Subject Code
</label>

<input
    type="text"
    name="code"
    class="form-control"
    placeholder="MATH"
>

</div>


<div class="mb-3">

<label class="form-label">
    Description
</label>

<textarea
    name="description"
    class="form-control"
    rows="3"
></textarea>

</div>


<button
    type="submit"
    class="btn btn-success w-100"
>

<i class="fa-solid fa-plus me-2"></i>

Add Subject

</button>

</form>

</div>

</div>

</div>


<div class="col-lg-8">

<div class="card">

<div class="card-header">
    Subject List
</div>


<div class="table-responsive">

<table class="table align-middle mb-0">

<thead>

<tr>

<th>Subject</th>
<th>Code</th>
<th>Status</th>

</tr>

</thead>


<tbody>

<?php foreach ($subjects as $subject): ?>

<tr>

<td>

<div class="fw-semibold">

<?= htmlspecialchars(
    $subject['name']
) ?>

</div>

<small class="text-muted">

<?= htmlspecialchars(
    $subject['description']
    ?? ''
) ?>

</small>

</td>


<td>

<?= htmlspecialchars(
    $subject['code']
    ?? '-'
) ?>

</td>


<td>

<span class="badge
    <?= $subject['status'] === 'active'
        ? 'bg-success'
        : 'bg-secondary'
    ?>
">

<?= htmlspecialchars(
    ucfirst($subject['status'])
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