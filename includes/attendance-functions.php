<?php

/**
 * Calculate attendance percentage.
 *
 * Present + Late are treated as attended.
 */
function calculate_attendance_percentage(
    int $totalClasses,
    int $attendedClasses
): float {

    if ($totalClasses <= 0) {
        return 0;
    }

    return round(
        ($attendedClasses / $totalClasses) * 100,
        2
    );
}


/**
 * Return attendance risk level.
 */
function attendance_risk_level(
    float $percentage
): string {

    if (
        $percentage >=
        ATTENDANCE_NORMAL_THRESHOLD
    ) {
        return 'Normal';
    }

    if (
        $percentage >=
        ATTENDANCE_WARNING_THRESHOLD
    ) {
        return 'Warning';
    }

    return 'High Risk';
}


/**
 * Bootstrap badge class.
 */
function attendance_badge_class(
    string $status
): string {

    return match ($status) {

        'present' =>
            'bg-success',

        'absent' =>
            'bg-danger',

        'late' =>
            'bg-warning text-dark',

        'leave' =>
            'bg-info',

        default =>
            'bg-secondary'
    };
}