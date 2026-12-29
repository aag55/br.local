<?php
require __DIR__ . '/biorhythm.php';

$available_langs = ['ru', 'en', 'kz'];
$lang = isset($_GET['lang']) ? $_GET['lang'] : 'ru';
if (!in_array($lang, $available_langs, true)) {
    $lang = 'ru';
}

$pages = ['index' => 'index.tpl.html'];
$page = isset($_GET['page']) ? $_GET['page'] : 'index';
if (!isset($pages[$page])) {
    http_response_code(404);
    header('Content-Type: text/plain; charset=UTF-8');
    echo '404 Not Found';
    exit;
}

$strings = require __DIR__ . '/lang/' . $lang . '.php';
$template = file_get_contents(__DIR__ . '/templates/' . $pages[$page]);

$replace = ['{{lang}}' => $lang];
foreach ($strings as $key => $value) {
    $replace['{{' . $key . '}}'] = $value;
}
$replace['{{name_value}}'] = '';
$replace['{{birthdate_value}}'] = '';
$replace['{{startdate_value}}'] = br_format_date(br_today(), $lang);
$replace['{{period_value}}'] = '3';

header('Content-Type: text/html; charset=UTF-8');
echo strtr($template, $replace);
