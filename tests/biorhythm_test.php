<?php
require __DIR__ . '/../biorhythm.php';

$check = static function ($condition, $message) {
    if (!$condition) {
        fwrite(STDERR, $message . "\n");
        exit(1);
    }
};

$leapDate = br_parse_date('29.02.2020', 'ru');
$check($leapDate !== null && $leapDate->format('Y-m-d') === '2020-02-29', 'Valid leap date was rejected');
$check(br_parse_date('29.02.2019', 'ru') === null, 'Invalid leap date was accepted');
$check(br_parse_date('02/29/2020', 'en') !== null, 'English date format was rejected');
$check(br_parse_date('29.02.2020', 'en') === null, 'Russian date format was accepted for English');
$check(br_parse_date('31.04.2020', 'ru') === null, 'Invalid month day was accepted');
$check(br_parse_date('1.01.2020', 'ru') === null, 'Non-padded date was accepted');
$check(br_format_date($leapDate, 'en') === '02/29/2020', 'English date formatting failed');

$check(br_calculate_value(0, 23) === 50, 'Zero days must produce 50');
$check(br_calculate_value(23, 23) === 50, 'Full physical cycle must produce 50');
$check(br_calculate_value(7, 28) === 100, 'Emotional quarter cycle must produce 100');
$check(br_calculate_value(21, 28) === 0, 'Emotional three-quarter cycle must produce 0');
$check(br_calculate_value(33, 33) === 50, 'Full intellectual cycle must produce 50');

$birthdate = br_parse_date('01.01.2020', 'ru');
$startdate = br_parse_date('01.01.2020', 'ru');
$rows = br_calculate_rows($birthdate, $startdate, 3);
$check(count($rows) === 3, 'Period must produce the requested number of rows');
$check($rows[0]['physical'] === 50 && $rows[0]['emotional'] === 50 && $rows[0]['intellectual'] === 50, 'Birth date must produce 50 for all rhythms');
$check($rows[2]['date']->format('Y-m-d') === '2020-01-03', 'Calendar day iteration failed');

$nextYear = br_calculate_rows($birthdate, br_parse_date('01.01.2021', 'ru'), 1);
$check($nextYear[0]['days'] === 366, 'Leap year day count failed');
$monthRows = br_calculate_rows(br_parse_date('28.02.2020', 'ru'), br_parse_date('01.03.2020', 'ru'), 1);
$check($monthRows[0]['days'] === 2, 'Month transition day count failed');

echo "OK\n";
