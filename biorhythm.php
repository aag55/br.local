<?php
function br_date_format($lang) {
    return $lang === 'en' ? 'm/d/Y' : 'd.m.Y';
}

function br_utc() {
    return new DateTimeZone('UTC');
}

function br_today() {
    return new DateTimeImmutable('today', br_utc());
}

function br_parse_date($value, $lang) {
    if (!is_string($value) || $value === '') {
        return null;
    }

    $format = br_date_format($lang);
    $date = DateTimeImmutable::createFromFormat('!' . $format, $value, br_utc());
    $errors = DateTimeImmutable::getLastErrors();

    if ($date === false || ($errors !== false && ($errors['warning_count'] > 0 || $errors['error_count'] > 0)) || $date->format($format) !== $value) {
        return null;
    }

    return $date;
}

function br_format_date($date, $lang) {
    return $date->setTimezone(br_utc())->format(br_date_format($lang));
}

function br_calculate_value($days, $cycle) {
    return (int) round((sin(2 * pi() * $days / $cycle) + 1) * 50);
}

function br_calculate_rows($birthdate, $startdate, $period) {
    $cycles = [
        'physical' => 23,
        'emotional' => 28,
        'intellectual' => 33,
    ];
    $rows = [];

    for ($offset = 0; $offset < $period; $offset++) {
        $date = $startdate->modify(sprintf('+%d days', $offset));
        $days = (int) $birthdate->diff($date)->format('%a');
        $row = [
            'date' => $date,
            'days' => $days,
        ];

        foreach ($cycles as $rhythm => $cycle) {
            $row[$rhythm] = br_calculate_value($days, $cycle);
        }

        $rows[] = $row;
    }

    return $rows;
}
