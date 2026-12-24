<?php
/**
 * PHP Built-in Server Router untuk CodeIgniter 4
 */

// Error reporting untuk debug
ini_set('display_errors', 0);
ini_set('log_errors', 1);
error_reporting(E_ALL);

$uri = urldecode(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH));
$publicPath = __DIR__ . '/public';
$requestedFile = $publicPath . $uri;

// Serve static files langsung
if ($uri !== '/' && file_exists($requestedFile) && !is_dir($requestedFile)) {
    return false;
}

$_SERVER['SCRIPT_FILENAME'] = $publicPath . '/index.php';
$_SERVER['SCRIPT_NAME']     = '/index.php';
$_SERVER['PHP_SELF']        = '/index.php';

chdir($publicPath);
require $publicPath . '/index.php';
