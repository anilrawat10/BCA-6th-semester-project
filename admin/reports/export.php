<?php

require_once '../../config/config.php';
require_once '../includes/auth.php';

require_admin();


$type =
    $_GET['type'] ?? '';


$allowed =
    [
        'students',
        'attendance',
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

    http_response_code(400);

    exit(
        'Invalid report type.'
    );
}


/*
 * CSV headers.
 */

header(
    'Content-Type: text/csv; charset=UTF-8'
);

header(
    'Content-Disposition: attachment; filename="'
    . $type
    . '-report-'
    . date('Y-m-d')
    . '.csv"'
);


$output =
    fopen(
        'php://output',
        'w'
    );


/*
 * UTF-8 BOM for Excel compatibility.
 */

fprintf(
    $output,
    "\xEF\xBB\xBF"
);


switch ($type) {


    /* =================================================
       STUDENTS
       ================================================= */

    case 'students':

        fputcsv(
            $output,
            [
                'Student ID',
                'Admission No',
                'Name',
                'Gender',
                'Class',
                'Phone',
                'Status'
            ]
        );


        $stmt = $pdo->query("
            SELECT

                s.student_id,

                s.admission_no,

                s.name,

                s.gender,

                c.name AS class_name,

                s.phone,

                s.status

            FROM students s

            LEFT JOIN classes c
                ON c.id = s.class_id

            ORDER BY s.name
        ");


        while (
            $row =
                $stmt->fetch()
        ) {

            fputcsv(
                $output,
                [
                    $row['student_id'],
                    $row['admission_no'],
                    $row['name'],
                    $row['gender'],
                    $row['class_name'],
                    $row['phone'],
                    $row['status']
                ]
            );
        }

        break;


    /* =================================================
       FEES
       ================================================= */

    case 'fees':

        fputcsv(
            $output,
            [
                'Student ID',
                'Student Name',
                'Class',
                'Total Fee',
                'Paid',
                'Outstanding'
            ]
        );


        $stmt = $pdo->query("
            SELECT

                s.student_id,

                s.name,

                c.name AS class_name,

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
                ) AS total_paid

            FROM students s

            LEFT JOIN classes c
                ON c.id = s.class_id

            ORDER BY s.name
        ");


        while (
            $row =
                $stmt->fetch()
        ) {

            $total =
                (float)$row['total_fee'];

            $paid =
                (float)$row['total_paid'];

            $outstanding =
                max(
                    0,
                    $total - $paid
                );


            fputcsv(
                $output,
                [
                    $row['student_id'],
                    $row['name'],
                    $row['class_name'],
                    $total,
                    $paid,
                    $outstanding
                ]
            );
        }

        break;


    /* =================================================
       PAYMENTS
       ================================================= */

    case 'payments':

        fputcsv(
            $output,
            [
                'Date',
                'Student ID',
                'Student Name',
                'Amount',
                'Payment Method',
                'Transaction ID'
            ]
        );


        $stmt = $pdo->query("
            SELECT

                p.payment_date,

                s.student_id,

                s.name,

                p.amount,

                p.payment_method,

                p.transaction_id

            FROM payments p

            INNER JOIN students s
                ON s.id = p.student_id

            WHERE p.status = 'success'

            ORDER BY
                p.payment_date DESC
        ");


        while (
            $row =
                $stmt->fetch()
        ) {

            fputcsv(
                $output,
                [
                    $row['payment_date'],
                    $row['student_id'],
                    $row['name'],
                    $row['amount'],
                    $row['payment_method'],
                    $row['transaction_id']
                ]
            );
        }

        break;


    /* =================================================
       EXPENSES
       ================================================= */

    case 'expenses':

        fputcsv(
            $output,
            [
                'Date',
                'Category',
                'Amount',
                'Payment Method',
                'Description'
            ]
        );


        $stmt = $pdo->query("
            SELECT

                expense_date,

                category,

                amount,

                payment_method,

                description

            FROM expenses

            ORDER BY
                expense_date DESC
        ");


        while (
            $row =
                $stmt->fetch()
        ) {

            fputcsv(
                $output,
                [
                    $row['expense_date'],
                    $row['category'],
                    $row['amount'],
                    $row['payment_method'],
                    $row['description']
                ]
            );
        }

        break;


    /* =================================================
       RESULTS
       ================================================= */

    case 'results':

        fputcsv(
            $output,
            [
                'Student ID',
                'Student Name',
                'Class',
                'Exam',
                'Percentage',
                'Grade',
                'Status'
            ]
        );


        $stmt = $pdo->query("
            SELECT

                s.student_id,

                s.name AS student_name,

                c.name AS class_name,

                e.name AS exam_name,

                r.percentage,

                r.grade,

                r.result_status

            FROM results r

            INNER JOIN students s
                ON s.id = r.student_id

            LEFT JOIN classes c
                ON c.id = s.class_id

            INNER JOIN exams e
                ON e.id = r.exam_id

            ORDER BY
                e.id DESC,
                s.name
        ");


        while (
            $row =
                $stmt->fetch()
        ) {

            fputcsv(
                $output,
                [
                    $row['student_id'],
                    $row['student_name'],
                    $row['class_name'],
                    $row['exam_name'],
                    $row['percentage'],
                    $row['grade'],
                    $row['result_status']
                ]
            );
        }

        break;


    /* =================================================
       ATTENDANCE
       ================================================= */

    case 'attendance':

        fputcsv(
            $output,
            [
                'Student ID',
                'Student Name',
                'Class',
                'Total Classes',
                'Present',
                'Attendance %'
            ]
        );


        $stmt = $pdo->query("
            SELECT

                s.student_id,

                s.name,

                c.name AS class_name,

                COUNT(ad.id) AS total_classes,

                SUM(
                    CASE
                        WHEN ad.status = 'present'
                        THEN 1
                        ELSE 0
                    END
                ) AS present_classes

            FROM students s

            LEFT JOIN classes c
                ON c.id = s.class_id

            LEFT JOIN attendance_details ad
                ON ad.student_id = s.id

            LEFT JOIN attendance a
                ON a.id = ad.attendance_id

            WHERE s.status = 'active'

            GROUP BY
                s.id,
                s.student_id,
                s.name,
                c.name

            ORDER BY s.name
        ");


        while (
            $row =
                $stmt->fetch()
        ) {

            $total =
                (int)$row[
                    'total_classes'
                ];

            $present =
                (int)$row[
                    'present_classes'
                ];

            $percentage =
                $total > 0
                    ? (
                        $present /
                        $total
                    ) * 100
                    : 0;


            fputcsv(
                $output,
                [
                    $row['student_id'],
                    $row['name'],
                    $row['class_name'],
                    $total,
                    $present,
                    number_format(
                        $percentage,
                        2
                    )
                ]
            );
        }

        break;
}


fclose($output);

exit;