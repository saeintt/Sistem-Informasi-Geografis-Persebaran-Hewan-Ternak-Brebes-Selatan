<?php
/**
 * PHP Built-in Server Router untuk CodeIgniter 4
 */

// Dapatkan path yang diminta
$uri = urldecode(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH));

// Path ke folder public
$publicPath = __DIR__ . '/public';
$requestedFile = $publicPath . $uri;

// Serve static files langsung (css, js, images, dll)
if ($uri !== '/' && file_exists($requestedFile) && !is_dir($requestedFile)) {
    return false; // Biarkan PHP built-in server handle
}

// Set environment variables yang dibutuhkan CI4
$_SERVER['SCRIPT_FILENAME'] = $publicPath . '/index.php';
$_SERVER['SCRIPT_NAME']     = '/index.php';
$_SERVER['PHP_SELF']        = '/index.php';

// Pindah ke folder public dan jalankan CI4
chdir($publicPath);
require $publicPath . '/index.php';
