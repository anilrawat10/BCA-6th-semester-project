<?php

require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/../config/config.php';

require_admin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {

    header('Location: students.php');
    exit;
}


if (!verify_csrf_token($_POST['csrf_token'] ?? '')) {

    $_SESSION['error'] =
        'Invalid security token. Please try again.';

    header('Location: student-add.php');
    exit;
}


// ------------------------------------------------------------
// Input
// ------------------------------------------------------------

$action =
    trim($_POST['action'] ?? 'create');

$name =
    trim($_POST['name'] ?? '');

$student_id =
    trim($_POST['student_id'] ?? '');

$admission_no =
    trim($_POST['admission_no'] ?? '');

$gender =
    trim($_POST['gender'] ?? '');

$dob =
    trim($_POST['dob'] ?? '');

$phone =
    trim($_POST['phone'] ?? '');

$email =
    trim($_POST['email'] ?? '');

$address =
    trim($_POST['address'] ?? '');

$class_id =
    (int) ($_POST['class_id'] ?? 0);

$section =
    trim($_POST['section'] ?? '');

$admission_date =
    trim($_POST['admission_date'] ?? '');

$status =
    trim($_POST['status'] ?? 'active');

$guardian_name =
    trim($_POST['guardian_name'] ?? '');

$guardian_phone =
    trim($_POST['guardian_phone'] ?? '');

$guardian_email =
    trim($_POST['guardian_email'] ?? '');

$guardian_relation =
    trim($_POST['guardian_relation'] ?? '');


// ------------------------------------------------------------
// Validation
// ------------------------------------------------------------

$errors = [];


if ($name === '') {

    $errors[] =
        'Student name is required.';
}


if ($admission_no === '') {

    $errors[] =
        'Admission number is required.';
}


if (!in_array(
    $gender,
    ['Male', 'Female', 'Other'],
    true
)) {

    $errors[] =
        'Please select a valid gender.';
}


if ($phone === '') {

    $errors[] =
        'Student phone number is required.';
}


if ($class_id <= 0) {

    $errors[] =
        'Please select a class.';
}


if ($admission_date === '') {

    $errors[] =
        'Admission date is required.';
}


if ($guardian_name === '') {

    $errors[] =
        'Guardian name is required.';
}


if ($guardian_phone === '') {

    $errors[] =
        'Guardian phone number is required.';
}


if ($email !== '' &&
    !filter_var($email, FILTER_VALIDATE_EMAIL)
) {

    $errors[] =
        'Please enter a valid student email.';
}


if ($guardian_email !== '' &&
    !filter_var(
        $guardian_email,
        FILTER_VALIDATE_EMAIL
    )
) {

    $errors[] =
        'Please enter a valid guardian email.';
}


if (!in_array(
    $status,
    ['active', 'inactive'],
    true
)) {

    $status = 'active';
}


// ------------------------------------------------------------
// Check admission number
// ------------------------------------------------------------

$stmt = $pdo->prepare("
    SELECT COUNT(*)
    FROM students
    WHERE admission_no = :admission_no
");

$stmt->execute([
    ':admission_no' => $admission_no
]);

if ((int) $stmt->fetchColumn() > 0) {

    $errors[] =
        'Admission number already exists.';
}


// ------------------------------------------------------------
// Generate Student ID
// ------------------------------------------------------------

if ($student_id === '') {

    $stmt = $pdo->query("
        SELECT COUNT(*)
        FROM students
    ");

    $nextNumber =
        ((int) $stmt->fetchColumn()) + 1;

    $student_id =
        'GK' . date('Y') . str_pad(
            $nextNumber,
            4,
            '0',
            STR_PAD_LEFT
        );
}


// ------------------------------------------------------------
// Validate Student ID
// ------------------------------------------------------------

$stmt = $pdo->prepare("
    SELECT COUNT(*)
    FROM students
    WHERE student_id = :student_id
");

$stmt->execute([
    ':student_id' => $student_id
]);

if ((int) $stmt->fetchColumn() > 0) {

    $errors[] =
        'Student ID already exists.';
}


// ------------------------------------------------------------
// Photo Upload
// ------------------------------------------------------------

$photoName = null;


if (
    isset($_FILES['photo']) &&
    $_FILES['photo']['error'] !== UPLOAD_ERR_NO_FILE
) {

    $photo =
        $_FILES['photo'];

    if ($photo['error'] !== UPLOAD_ERR_OK) {

        $errors[] =
            'Student photo upload failed.';

    } elseif ($photo['size'] > MAX_UPLOAD_SIZE) {

        $errors[] =
            'Student photo cannot exceed 5MB.';

    } else {

        $allowedMimeTypes = [
            'image/jpeg' => 'jpg',
            'image/png' => 'png'
        ];

        $finfo =
            new finfo(FILEINFO_MIME_TYPE);

        $mime =
            $finfo->file(
                $photo['tmp_name']
            );

        if (
            !isset(
                $allowedMimeTypes[$mime]
            )
        ) {

            $errors[] =
                'Only JPG, JPEG and PNG photos are allowed.';

        } else {

            $extension =
                $allowedMimeTypes[$mime];

            $photoName =
                bin2hex(
                    random_bytes(16)
                ) .
                '.' .
                $extension;

            $uploadDir =
                __DIR__ .
                '/../uploads/students/';

            if (!is_dir($uploadDir)) {

                mkdir(
                    $uploadDir,
                    0755,
                    true
                );
            }

            $destination =
                $uploadDir .
                $photoName;

            if (
                !move_uploaded_file(
                    $photo['tmp_name'],
                    $destination
                )
            ) {

                $errors[] =
                    'Unable to save student photo.';

                $photoName = null;
            }
        }
    }
}


// ------------------------------------------------------------
// Return Errors
// ------------------------------------------------------------

if (!empty($errors)) {

    $_SESSION['error'] =
        implode('<br>', $errors);

    header('Location: student-add.php');

    exit;
}


// ------------------------------------------------------------
// Insert Student
// ------------------------------------------------------------

try {

    $pdo->beginTransaction();


    $sql = "
        INSERT INTO students
        (
            student_id,
            admission_no,
            name,
            gender,
            dob,
            phone,
            email,
            address,
            guardian_name,
            guardian_phone,
            guardian_email,
            guardian_relation,
            class_id,
            section,
            admission_date,
            photo,
            status
        )

        VALUES
        (
            :student_id,
            :admission_no,
            :name,
            :gender,
            :dob,
            :phone,
            :email,
            :address,
            :guardian_name,
            :guardian_phone,
            :guardian_email,
            :guardian_relation,
            :class_id,
            :section,
            :admission_date,
            :photo,
            :status
        )
    ";


    $stmt =
        $pdo->prepare($sql);


    $stmt->execute([

        ':student_id' =>
            $student_id,

        ':admission_no' =>
            $admission_no,

        ':name' =>
            $name,

        ':gender' =>
            $gender,

        ':dob' =>
            $dob !== ''
                ? $dob
                : null,

        ':phone' =>
            $phone,

        ':email' =>
            $email !== ''
                ? $email
                : null,

        ':address' =>
            $address !== ''
                ? $address
                : null,

        ':guardian_name' =>
            $guardian_name,

        ':guardian_phone' =>
            $guardian_phone,

        ':guardian_email' =>
            $guardian_email !== ''
                ? $guardian_email
                : null,

        ':guardian_relation' =>
            $guardian_relation !== ''
                ? $guardian_relation
                : null,

        ':class_id' =>
            $class_id,

        ':section' =>
            $section !== ''
                ? $section
                : null,

        ':admission_date' =>
            $admission_date,

        ':photo' =>
            $photoName,

        ':status' =>
            $status
    ]);


    $pdo->commit();


    $_SESSION['success'] =
        'Student added successfully. Student ID: '
        . $student_id;


    header('Location: students.php');

    exit;


} catch (Throwable $e) {

    if ($pdo->inTransaction()) {

        $pdo->rollBack();
    }


    if (
        $photoName !== null &&
        file_exists(
            __DIR__ .
            '/../uploads/students/' .
            $photoName
        )
    ) {

        unlink(
            __DIR__ .
            '/../uploads/students/' .
            $photoName
        );
    }


    error_log(
        'Student insertion error: ' .
        $e->getMessage()
    );


    $_SESSION['error'] =
        'Unable to add student. Please try again.';

    header('Location: student-add.php');

    exit;
}