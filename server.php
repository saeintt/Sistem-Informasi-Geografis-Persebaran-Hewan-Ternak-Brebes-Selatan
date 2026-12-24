<?php

/**
 * Router untuk PHP built-in server
 * Melayani static files langsung, sisanya ke index.php
 */

$uri = urldecode(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH));
$file = __DIR__ . '/public' . $uri;

// Kalau file static ada (css, js, img, dll) — serve langsung
if ($uri !== '/' && file_exists($file) && !is_dir($file)) {
    return false;
}

// Semua request lain → ke CI4 index.php
$_SERVER['SCRIPT_FILENAME'] = __DIR__ . '/public/index.php';
$_SERVER['SCRIPT_NAME']     = '/index.php';

chdir(__DIR__ . '/public');
require __DIR__ . '/public/index.php';
