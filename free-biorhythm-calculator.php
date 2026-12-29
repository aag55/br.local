<?php
require __DIR__ . '/biorhythm.php';

$available_langs = ['ru', 'en', 'kz'];
$request_method = isset($_SERVER['REQUEST_METHOD']) ? strtoupper($_SERVER['REQUEST_METHOD']) : 'GET';
$input = $request_method === 'POST' ? $_POST : $_GET;
$read = static function ($key) use ($input) {
    if (!array_key_exists($key, $input)) {
        return '';
    }
    if (!is_scalar($input[$key])) {
        return null;
    }
    return trim((string) $input[$key]);
};

$lang_value = $read('lang');
$lang = is_string($lang_value) && in_array($lang_value, $available_langs, true) ? $lang_value : 'ru';
$strings = require __DIR__ . '/lang/' . $lang . '.php';

$name = $read('name');
if ($name === null || $name === '') {
    $name = 'anonymous';
}

$birthdate_input = $read('birthdate');
$startdate_input = $read('startdate');
$period_input = $read('period');
if ($birthdate_input === null) {
    $birthdate_input = '';
}
if ($startdate_input === null) {
    $startdate_input = 'invalid';
}
if ($period_input === null) {
    $period_input = 'invalid';
}

$birthdate = br_parse_date($birthdate_input, $lang);
$startdate = $startdate_input === '' ? br_today() : br_parse_date($startdate_input, $lang);
$period = 3;
$errors = [];

if ($birthdate === null) {
    $errors[] = $strings['error_birthdate'];
}
if ($startdate === null) {
    $errors[] = $strings['error_startdate'];
}
if ($period_input !== '') {
    if (!preg_match('/^\d+$/', $period_input) || (int) $period_input < 1 || (int) $period_input > 30) {
        $errors[] = $strings['error_period'];
    } else {
        $period = (int) $period_input;
    }
}
if ($birthdate !== null && $startdate !== null && $startdate < $birthdate) {
    $errors[] = $strings['error_start_before_birth'];
}

$birthdate_value = $birthdate_input;
$startdate_value = $startdate_input === '' && $startdate !== null ? br_format_date($startdate, $lang) : $startdate_input;
$period_value = $period_input === '' ? (string) $period : $period_input;
if (!$errors) {
    $birthdate_value = br_format_date($birthdate, $lang);
    $startdate_value = br_format_date($startdate, $lang);
    $period_value = (string) $period;
}

$rows = $errors ? [] : br_calculate_rows($birthdate, $startdate, $period);
$row_html = '';
$chart_data = [];
foreach ($rows as $row) {
    $formatted_date = br_format_date($row['date'], $lang);
    $row_html .= '<tr><td>' . htmlspecialchars($formatted_date, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') . '</td><td>' . $row['physical'] . '</td><td>' . $row['emotional'] . '</td><td>' . $row['intellectual'] . '</td></tr>';
    $chart_data[] = [
        'date' => $formatted_date,
        'physical' => $row['physical'],
        'emotional' => $row['emotional'],
        'intellectual' => $row['intellectual'],
    ];
}

$error_html = '';
if ($errors) {
    $error_html = '<ul>';
    foreach ($errors as $error) {
        $error_html .= '<li>' . htmlspecialchars($error, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') . '</li>';
    }
    $error_html .= '</ul>';
}

$chart_json = json_encode($chart_data, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_UNICODE);
if ($chart_json === false) {
    $chart_json = '[]';
}

$template = file_get_contents(__DIR__ . '/templates/results.tpl.html');
$replace = ['{{lang}}' => $lang];
foreach ($strings as $key => $value) {
    $replace['{{' . $key . '}}'] = $value;
}
$replace['{{name}}'] = htmlspecialchars($name, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
$replace['{{name_value}}'] = htmlspecialchars($name, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
$replace['{{birthdate_value}}'] = htmlspecialchars($birthdate_value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
$replace['{{startdate_value}}'] = htmlspecialchars($startdate_value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
$replace['{{period_value}}'] = htmlspecialchars($period_value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
$replace['{{errors}}'] = $error_html;
$replace['{{results_rows}}'] = $row_html;
$replace['{{chart_data}}'] = $chart_json;
$replace['{{results_hidden}}'] = $errors ? ' hidden' : '';

http_response_code($errors ? 422 : 200);
header('Content-Type: text/html; charset=UTF-8');
echo strtr($template, $replace);
