<?php

/**
 * Escape report output.
 */
function report_escape($value): string
{
    return htmlspecialchars(
        (string)$value,
        ENT_QUOTES,
        'UTF-8'
    );
}


/**
 * Validate date.
 */
function valid_report_date(
    ?string $date
): ?string {

    if (!$date) {
        return null;
    }

    $d = DateTime::createFromFormat(
        'Y-m-d',
        $date
    );

    if (
        !$d ||
        $d->format('Y-m-d') !== $date
    ) {
        return null;
    }

    return $date;
}


/**
 * Format money.
 */
function report_money(
    float $amount
): string {

    return 'Rs. ' .
        number_format(
            $amount,
            2
        );
}


/**
 * Build date conditions.
 */
function report_date_condition(
    string $column,
    ?string $from,
    ?string $to,
    array &$params
): string {

    $conditions = [];

    $from = valid_report_date($from);
    $to   = valid_report_date($to);

    if ($from) {

        $conditions[] =
            "$column >= :report_from";

        $params['report_from'] =
            $from . ' 00:00:00';
    }

    if ($to) {

        $conditions[] =
            "$column <= :report_to";

        $params['report_to'] =
            $to . ' 23:59:59';
    }

    return $conditions
        ? ' AND ' . implode(
            ' AND ',
            $conditions
        )
        : '';
}