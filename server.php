<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

$uri = urldecode(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH));
$publicPath = __DIR__ . '/public';
$requestedFile = $publicPath . $uri;

// Serve static files langsung
if ($uri !== '/' && file_exists($requestedFile) && !is_dir($requestedFile)) {
    return false;
}

// Debug info kalau akses /debug
if ($uri === '/debug') {
    echo '<pre>';
    echo 'PHP: ' . PHP_VERSION . "\n";
    echo 'CWD: ' . getcwd() . "\n";
    echo 'DIR: ' . __DIR__ . "\n";
    echo 'public/index.php exists: ' . (file_exists($publicPath . '/index.php') ? 'YES' : 'NO') . "\n";
    echo 'writable exists: ' . (file_exists(__DIR__ . '/writable') ? 'YES' : 'NO') . "\n";
    echo 'writable/database exists: ' . (file_exists(__DIR__ . '/writable/database') ? 'YES' : 'NO') . "\n";
    echo 'db file exists: ' . (file_exists(__DIR__ . '/writable/database/webgis_ternak.db') ? 'YES' : 'NO') . "\n";
    echo 'vendor exists: ' . (file_exists(__DIR__ . '/vendor/autoload.php') ? 'YES' : 'NO') . "\n";
    echo 'PORT: ' . getenv('PORT') . "\n";
    echo '</pre>';
    exit;
}

$_SERVER['SCRIPT_FILENAME'] = $publicPath . '/index.php';
$_SERVER['SCRIPT_NAME']     = '/index.php';
$_SERVER['PHP_SELF']        = '/index.php';

chdir($publicPath);

try {
    require $publicPath . '/index.php';
} catch (\Throwable $e) {
    echo '<pre style="color:red">';
    echo 'ERROR: ' . $e->getMessage() . "\n";
    echo 'FILE: ' . $e->getFile() . ':' . $e->getLine() . "\n";
    echo '</pre>';
}
