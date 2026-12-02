<?php

require_once '../../config/config.php';
require_once '../includes/auth.php';

require_admin();


$type =
    $_GET['type'] ?? '';


$allowed = [
    'students',
    'fees',
    'payments',
    'expenses',
    'results'
];


if (
    !in_array(
        $type,
        $allowed,
        true
    )
) {

    exit(
        'Invalid report.'
    );
}

?>

<!DOCTYPE html>

<html lang="en">

<head>

    <meta charset="UTF-8">

    <title>
        Gyan Kendra Report
    </title>

    <style>

        body {
            font-family: Arial, sans-serif;
            margin: 30px;
        }

        h1 {
            margin-bottom: 5px;
        }

        .subtitle {
            color: #666;
            margin-bottom: 25px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th,
        td {
            border: 1px solid #ccc;
            padding: 8px;
            text-align: left;
        }

        th {
            background: #f2f2f2;
        }

        .print-button {
            margin-bottom: 20px;
            padding: 10px 15px;
            cursor: pointer;
        }

        @media print {

            .print-button {
                display: none;
            }

        }

    </style>

</head>

<body>

<button
    class="print-button"
    onclick="window.print()"
>
    Print Report
</button>


<h1>
    Gyan Kendra
</h1>

<div class="subtitle">
    Gyan Kendra Education Management System
</div>

<h2>
    <?= htmlspecialchars(
        ucfirst($type)
    ) ?> Report
</h2>


<p>
    Generated:
    <?= date('Y-m-d H:i:s') ?>
</p>


<?php if ($type === 'students'): ?>

    <?php

    $rows =
        $pdo->query("
            SELECT

                s.student_id,

                s.name,

                s.admission_no,

                c.name AS class_name,

                s.phone,

                s.status

            FROM students s

            LEFT JOIN classes c
                ON c.id = s.class_id

            ORDER BY s.name
        ")->fetchAll();

    ?>

    <table>

        <thead>

            <tr>
                <th>Student ID</th>
                <th>Name</th>
                <th>Admission No.</th>
                <th>Class</th>
                <th>Phone</th>
                <th>Status</th>
            </tr>

        </thead>

        <tbody>

        <?php foreach ($rows as $row): ?>

            <tr>

                <td>
                    <?= htmlspecialchars(
                        $row['student_id']
                    ) ?>
                </td>

                <td>
                    <?= htmlspecialchars(
                        $row['name']
                    ) ?>
                </td>

                <td>
                    <?= htmlspecialchars(
                        $row['admission_no']
                    ) ?>
                </td>

                <td>
                    <?= htmlspecialchars(
                        $row['class_name'] ?? '-'
                    ) ?>
                </td>

                <td>
                    <?= htmlspecialchars(
                        $row['phone'] ?? '-'
                    ) ?>
                </td>

                <td>
                    <?= htmlspecialchars(
                        $row['status']
                    ) ?>
                </td>

            </tr>

        <?php endforeach; ?>

        </tbody>

    </table>

<?php endif; ?>


<?php if ($type === 'fees'): ?>

    <?php

    $rows =
        $pdo->query("
            SELECT

                s.student_id,

                s.name,

                COALESCE(
                    (
                        SELECT SUM(f.amount)
                        FROM fees f
                        WHERE f.student_id = s.id
                    ),
                    0
                ) AS total_fee,

                COALESCE(
                    (
                        SELECT SUM(p.amount)
                        FROM payments p
                        WHERE p.student_id = s.id
                        AND p.status = 'success'
                    ),
                    0
                ) AS paid

            FROM students s

            ORDER BY s.name
        ")->fetchAll();

    ?>

    <table>

        <thead>

            <tr>

                <th>Student ID</th>
                <th>Name</th>
                <th>Total Fee</th>
                <th>Paid</th>
                <th>Outstanding</th>

            </tr>

        </thead>

        <tbody>

        <?php foreach ($rows as $row): ?>

            <?php

            $total =
                (float)$row['total_fee'];

            $paid =
                (float)$row['paid'];

            $outstanding =
                max(
                    0,
                    $total - $paid
                );

            ?>

            <tr>

                <td>
                    <?= htmlspecialchars(
                        $row['student_id']
                    ) ?>
                </td>

                <td>
                    <?= htmlspecialchars(
                        $row['name']
                    ) ?>
                </td>

                <td>
                    Rs.
                    <?= number_format(
                        $total,
                        2
                    ) ?>
                </td>

                <td>
                    Rs.
                    <?= number_format(
                        $paid,
                        2
                    ) ?>
                </td>

                <td>
                    Rs.
                    <?= number_format(
                        $outstanding,
                        2
                    ) ?>
                </td>

            </tr>

        <?php endforeach; ?>

        </tbody>

    </table>

<?php endif; ?>


</body>

</html>