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
        'Invalid security token.';

    header('Location: students.php');

    exit;
}


$id =
    (int) ($_POST['id'] ?? 0);


if ($id <= 0) {

    $_SESSION['error'] =
        'Invalid student ID.';

    header('Location: students.php');

    exit;
}


// ------------------------------------------------------------
// Get existing student
// ------------------------------------------------------------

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


// ------------------------------------------------------------
// Inputs
// ------------------------------------------------------------

$name =
    trim($_POST['name'] ?? '');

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
    $errors[] = 'Student name is required.';
}


if ($admission_no === '') {
    $errors[] = 'Admission number is required.';
}


if (!in_array(
    $gender,
    ['Male', 'Female', 'Other'],
    true
)) {

    $errors[] = 'Invalid gender.';
}


if ($phone === '') {
    $errors[] = 'Student phone is required.';
}


if ($class_id <= 0) {
    $errors[] = 'Please select a class.';
}


if ($admission_date === '') {
    $errors[] = 'Admission date is required.';
}


if ($guardian_name === '') {
    $errors[] = 'Guardian name is required.';
}


if ($guardian_phone === '') {
    $errors[] = 'Guardian phone is required.';
}


if (
    $email !== '' &&
    !filter_var(
        $email,
        FILTER_VALIDATE_EMAIL
    )
) {

    $errors[] = 'Invalid student email.';
}


if (
    $guardian_email !== '' &&
    !filter_var(
        $guardian_email,
        FILTER_VALIDATE_EMAIL
    )
) {

    $errors[] = 'Invalid guardian email.';
}


if (!in_array(
    $status,
    ['active', 'inactive', 'blocked'],
    true
)) {

    $errors[] = 'Invalid status.';
}


// ------------------------------------------------------------
// Duplicate admission number
// ------------------------------------------------------------

$stmt = $pdo->prepare("
    SELECT COUNT(*)
    FROM students
    WHERE admission_no = :admission_no
      AND id != :id
");

$stmt->execute([
    ':admission_no' => $admission_no,
    ':id' => $id
]);

if ((int) $stmt->fetchColumn() > 0) {

    $errors[] =
        'Admission number already exists.';
}


// ------------------------------------------------------------
// Photo
// ------------------------------------------------------------

$photoName =
    $student['photo'];


if (
    isset($_FILES['photo']) &&
    $_FILES['photo']['error'] !== UPLOAD_ERR_NO_FILE
) {

    $photo =
        $_FILES['photo'];


    if ($photo['error'] !== UPLOAD_ERR_OK) {

        $errors[] =
            'Photo upload failed.';

    } elseif (
        $photo['size'] > MAX_UPLOAD_SIZE
    ) {

        $errors[] =
            'Photo cannot exceed 5MB.';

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


        if (!isset(
            $allowedMimeTypes[$mime]
        )) {

            $errors[] =
                'Only JPG, JPEG and PNG are allowed.';

        } else {

            $extension =
                $allowedMimeTypes[$mime];

            $newPhotoName =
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


            if (
                move_uploaded_file(
                    $photo['tmp_name'],
                    $uploadDir .
                    $newPhotoName
                )
            ) {

                $photoName =
                    $newPhotoName;

            } else {

                $errors[] =
                    'Unable to save photo.';
            }
        }
    }
}


// ------------------------------------------------------------
// Validation failure
// ------------------------------------------------------------

if (!empty($errors)) {

    $_SESSION['error'] =
        implode('<br>', $errors);

    header(
        'Location: student-edit.php?id=' .
        $id
    );

    exit;
}


// ------------------------------------------------------------
// Update
// ------------------------------------------------------------

try {

    $stmt = $pdo->prepare("
        UPDATE students

        SET
            admission_no = :admission_no,
            name = :name,
            gender = :gender,
            dob = :dob,
            phone = :phone,
            email = :email,
            address = :address,
            guardian_name = :guardian_name,
            guardian_phone = :guardian_phone,
            guardian_email = :guardian_email,
            guardian_relation = :guardian_relation,
            class_id = :class_id,
            section = :section,
            admission_date = :admission_date,
            photo = :photo,
            status = :status

        WHERE id = :id

        LIMIT 1
    ");


    $stmt->execute([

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
            $status,

        ':id' =>
            $id
    ]);


    // Delete old photo only after successful DB update

    if (
        $photoName !== $student['photo'] &&
        !empty($student['photo'])
    ) {

        $oldPhoto =
            __DIR__ .
            '/../uploads/students/' .
            $student['photo'];

        if (file_exists($oldPhoto)) {

            unlink($oldPhoto);
        }
    }


    $_SESSION['success'] =
        'Student updated successfully.';


    header(
        'Location: student-view.php?id=' .
        $id
    );

    exit;


} catch (Throwable $e) {

    error_log(
        'Student update error: ' .
        $e->getMessage()
    );


    $_SESSION['error'] =
        'Unable to update student.';

    header(
        'Location: student-edit.php?id=' .
        $id
    );

    exit;
}