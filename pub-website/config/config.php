<?php
declare(strict_types=1);

require_once __DIR__ . '/constants.php';

define('APP_ENV', 'development');
define('APP_DEBUG', true);

define('DB_HOST', '127.0.0.1');
define('DB_PORT', '3306');
define('DB_NAME', 'blackhart');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_CHARSET', 'utf8mb4');

date_default_timezone_set('UTC');

$scheme   = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
$host     = $_SERVER['HTTP_HOST'] ?? 'localhost';
$docRoot  = isset($_SERVER['DOCUMENT_ROOT']) ? str_replace('\\', '/', realpath($_SERVER['DOCUMENT_ROOT'])) : '';
$rootPath = str_replace('\\', '/', ROOT_PATH);
$basePath = '';
if ($docRoot !== '' && strpos($rootPath, $docRoot) === 0) {
    $basePath = substr($rootPath, strlen($docRoot));
}
define('BASE_URL', rtrim($scheme . '://' . $host . $basePath, '/'));
unset($scheme, $host, $docRoot, $rootPath, $basePath);

if (APP_DEBUG) {
    error_reporting(E_ALL);
    ini_set('display_errors', '1');
} else {
    error_reporting(0);
    ini_set('display_errors', '0');
    ini_set('log_errors', '1');
    ini_set('error_log', ROOT_PATH . '/php-error.log');
}