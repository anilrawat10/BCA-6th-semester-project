<?php

require_once __DIR__ . '/../../config/config.php';

/**
 * Grade calculation.
 *
 * 90-100 = A+
 * 80-89  = A
 * 70-79  = B+
 * 60-69  = B
 * 50-59  = C+
 * 40-49  = C
 * Below 40 = F
 */
function calculate_grade(float $percentage): string
{
    if ($percentage >= 90) {
        return 'A+';
    }

    if ($percentage >= 80) {
        return 'A';
    }

    if ($percentage >= 70) {
        return 'B+';
    }

    if ($percentage >= 60) {
        return 'B';
    }

    if ($percentage >= 50) {
        return 'C+';
    }

    if ($percentage >= 40) {
        return 'C';
    }

    return 'F';
}


/**
 * Pass / Fail.
 */
function calculate_result_status(float $percentage): string
{
    return $percentage >= 40 ? 'Pass' : 'Fail';
}


/**
 * Generate result from marks.
 */
function calculate_result(array $marks): array
{
    $total = 0;
    $obtained = 0;

    foreach ($marks as $mark) {
        $max = (float)$mark['max_marks'];
        $got = (float)$mark['marks_obtained'];

        $total += $max;
        $obtained += $got;
    }

    $percentage = $total > 0
        ? round(($obtained / $total) * 100, 2)
        : 0;

    return [
        'total_marks'    => $total,
        'obtained_marks' => $obtained,
        'percentage'     => $percentage,
        'grade'          => calculate_grade($percentage),
        'result_status'  => calculate_result_status($percentage)
    ];
}