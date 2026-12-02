<?php

require_once '../config/config.php';

$checks = [];


/*
 * PHP version
 */

$checks[] = [

    'name' =>
        'PHP Version',

    'status' =>
        version_compare(
            PHP_VERSION,
            '8.0.0',
            '>='
        ),

    'details' =>
        PHP_VERSION
];


/*
 * PDO
 */

$checks[] = [

    'name' =>
        'PDO Available',

    'status' =>
        class_exists('PDO'),

    'details' =>
        class_exists('PDO')
            ? 'Available'
            : 'Missing'
];


/*
 * HTTPS
 */

$is_https =
    !empty($_SERVER['HTTPS'])
    &&
    $_SERVER['HTTPS'] !== 'off';


$checks[] = [

    'name' =>
        'HTTPS',

    'status' =>
        $is_https,

    'details' =>
        $is_https
            ? 'Enabled'
            : 'Local HTTP / development'
];


/*
 * Session
 */

$checks[] = [

    'name' =>
        'Session Active',

    'status' =>
        session_status()
        === PHP_SESSION_ACTIVE,

    'details' =>
        session_status()
        === PHP_SESSION_ACTIVE
            ? 'Active'
            : 'Inactive'
];


/*
 * CSRF
 */

$checks[] = [

    'name' =>
        'CSRF Token',

    'status' =>
        !empty(
            $_SESSION['csrf_token']
        ),

    'details' =>
        !empty(
            $_SESSION['csrf_token']
        )
            ? 'Generated'
            : 'Missing'
];


/*
 * Upload directory
 */

$upload_dir =
    __DIR__
    . '/../uploads';


$checks[] = [

    'name' =>
        'Upload Directory',

    'status' =>
        is_dir($upload_dir),

    'details' =>
        is_dir($upload_dir)
            ? 'Exists'
            : 'Missing'
];


/*
 * Database
 */

try {

    $pdo->query(
        'SELECT 1'
    );

    $db_ok = true;

} catch (Throwable $e) {

    $db_ok = false;
}


$checks[] = [

    'name' =>
        'Database Connection',

    'status' =>
        $db_ok,

    'details' =>
        $db_ok
            ? 'Connected'
            : 'Failed'
];

?>

<!DOCTYPE html>

<html>

<head>

    <meta charset="UTF-8">

    <title>
        Gyan Kendra Security Check
    </title>

    <style>

        body {
            font-family: Arial, sans-serif;
            margin: 40px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th,
        td {
            padding: 12px;
            border: 1px solid #ddd;
        }

        .pass {
            color: green;
            font-weight: bold;
        }

        .fail {
            color: red;
            font-weight: bold;
        }

    </style>

</head>

<body>

<h1>
    Gyan Kendra Security Check
</h1>

<p>
    Development audit only.
</p>


<table>

    <thead>

        <tr>

            <th>Check</th>
            <th>Status</th>
            <th>Details</th>

        </tr>

    </thead>

    <tbody>

    <?php foreach (
        $checks
        as $check
    ): ?>

        <tr>

            <td>
                <?= e(
                    $check['name']
                ) ?>
            </td>

            <td class="<?=
                $check['status']
                    ? 'pass'
                    : 'fail'
            ?>">

                <?= $check['status']
                    ? 'PASS'
                    : 'CHECK' ?>

            </td>

            <td>
                <?= e(
                    $check['details']
                ) ?>
            </td>

        </tr>

    <?php endforeach; ?>

    </tbody>

</table>

</body>

</html>