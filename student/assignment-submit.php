<?php

require_once 'includes/auth.php';

require_student();

$student = current_student();

$student_id = (int)$student['id'];
$class_id = (int)$student['class_id'];

$assignment_id =
    filter_input(
        INPUT_GET,
        'id',
        FILTER_VALIDATE_INT
    );

if (!$assignment_id) {
    exit('Invalid assignment.');
}


/*
|--------------------------------------------------------------------------
| Fetch Assignment
|--------------------------------------------------------------------------
*/

$stmt = $pdo->prepare("
    SELECT
        id,
        title,
        due_date
    FROM assignments

    WHERE id = :id
      AND class_id = :class_id

    LIMIT 1
");

$stmt->execute([
    'id' => $assignment_id,
    'class_id' => $class_id
]);

$assignment = $stmt->fetch();

if (!$assignment) {
    exit('Assignment not found.');
}


if (
    strtotime($assignment['due_date'])
    <
    strtotime(date('Y-m-d'))
) {
    exit('Assignment submission deadline has passed.');
}


if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (
        !verify_csrf_token(
            $_POST['csrf_token'] ?? ''
        )
    ) {
        exit('Invalid security token.');
    }


    if (
        empty($_FILES['assignment_file']['name'])
    ) {
        $_SESSION['error'] =
            'Please select a file.';

        header(
            'Location: assignment-submit.php?id='
            . $assignment_id
        );

        exit;
    }


    $file =
        $_FILES['assignment_file'];


    if (
        $file['error'] !== UPLOAD_ERR_OK
    ) {
        $_SESSION['error'] =
            'File upload failed.';

        header(
            'Location: assignment-submit.php?id='
            . $assignment_id
        );

        exit;
    }


    /*
    |--------------------------------------------------------------------------
    | File Validation
    |--------------------------------------------------------------------------
    */

    $max_size =
        5 * 1024 * 1024;


    if ($file['size'] > $max_size) {

        $_SESSION['error'] =
            'File size must not exceed 5 MB.';

        header(
            'Location: assignment-submit.php?id='
            . $assignment_id
        );

        exit;
    }


    $allowed_extensions = [
        'pdf',
        'jpg',
        'jpeg',
        'png',
        'doc',
        'docx'
    ];


    $extension =
        strtolower(
            pathinfo(
                $file['name'],
                PATHINFO_EXTENSION
            )
        );


    if (
        !in_array(
            $extension,
            $allowed_extensions,
            true
        )
    ) {

        $_SESSION['error'] =
            'This file type is not allowed.';

        header(
            'Location: assignment-submit.php?id='
            . $assignment_id
        );

        exit;
    }


    /*
    |--------------------------------------------------------------------------
    | Upload Directory
    |--------------------------------------------------------------------------
    */

    $upload_directory =
        __DIR__
        . '/../uploads/assignments/';


    if (
        !is_dir($upload_directory)
    ) {

        mkdir(
            $upload_directory,
            0755,
            true
        );
    }


    $new_filename =
        'assignment_'
        . $assignment_id
        . '_'
        . $student_id
        . '_'
        . bin2hex(
            random_bytes(8)
        )
        . '.'
        . $extension;


    $destination =
        $upload_directory
        . $new_filename;


    if (
        !move_uploaded_file(
            $file['tmp_name'],
            $destination
        )
    ) {

        $_SESSION['error'] =
            'Unable to save uploaded file.';

        header(
            'Location: assignment-submit.php?id='
            . $assignment_id
        );

        exit;
    }


    /*
    |--------------------------------------------------------------------------
    | Save Submission
    |--------------------------------------------------------------------------
    */

    try {

        $stmt = $pdo->prepare("
            SELECT id
            FROM assignment_submissions
            WHERE assignment_id = :assignment_id
              AND student_id = :student_id
            LIMIT 1
        ");

        $stmt->execute([
            'assignment_id' => $assignment_id,
            'student_id' => $student_id
        ]);

        $existing =
            $stmt->fetchColumn();


        if ($existing) {

            $_SESSION['error'] =
                'You have already submitted this assignment.';

            unlink($destination);

            header(
                'Location: assignment-view.php?id='
                . $assignment_id
            );

            exit;
        }


        $stmt = $pdo->prepare("
            INSERT INTO assignment_submissions
            (
                assignment_id,
                student_id,
                file_path,
                submitted_at
            )
            VALUES
            (
                :assignment_id,
                :student_id,
                :file_path,
                NOW()
            )
        ");

        $stmt->execute([
            'assignment_id' => $assignment_id,
            'student_id' => $student_id,
            'file_path' =>
                'uploads/assignments/'
                . $new_filename
        ]);


        $_SESSION['success'] =
            'Assignment submitted successfully.';


        header(
            'Location: assignment-view.php?id='
            . $assignment_id
        );

        exit;

    } catch (Throwable $e) {

        unlink($destination);

        error_log(
            'Assignment submission error: '
            . $e->getMessage()
        );

        $_SESSION['error'] =
            'Unable to submit assignment.';

        header(
            'Location: assignment-submit.php?id='
            . $assignment_id
        );

        exit;
    }
}


require_once '../includes/header.php';
require_once '../includes/navbar.php';
require_once '../includes/student-sidebar.php';

?>

<div class="main-content">

<div class="container-fluid py-4">

    <div class="card shadow-sm">

        <div class="card-body">

            <h4>
                Submit Assignment
            </h4>

            <p class="text-muted">

                <?= htmlspecialchars(
                    $assignment['title']
                ); ?>

            </p>


            <form method="POST"
                  enctype="multipart/form-data">

                <?= csrf_field(); ?>


                <div class="mb-3">

                    <label class="form-label">

                        Assignment File

                    </label>

                    <input
                        type="file"
                        name="assignment_file"
                        class="form-control"
                        accept=".pdf,.jpg,.jpeg,.png,.doc,.docx"
                        required
                    >

                    <small class="text-muted">

                        Maximum size: 5 MB.

                    </small>

                </div>


                <button
                    type="submit"
                    class="btn btn-success"
                >

                    <i class="fa-solid fa-upload"></i>

                    Submit Assignment

                </button>

            </form>

        </div>

    </div>

</div>

</div>

<?php require_once '../includes/footer.php'; ?>