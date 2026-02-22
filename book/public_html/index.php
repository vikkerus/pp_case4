<?php
ob_start();

define('DEBUG_LOG', __DIR__ . '/debug.log');
define('ROOT', __DIR__);
define('APP_PATH', ROOT . '/app');

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Подключаем конфиг базы данных
require_once ROOT . '/app/config/database.php'; 

require_once ROOT . '/app/models/Book.php';
require_once ROOT . '/app/models/Transaction.php';

$session_file = ROOT . '/app/core/Session.php';
$app_file     = ROOT . '/app/core/App.php';

if (!file_exists($session_file)) {
    die("Session.php не найден: $session_file");
}
if (!file_exists($app_file)) {
    die("App.php не найден: $app_file");
}

require_once $session_file;
require_once $app_file;

try {
    $app = new App\Core\App($pdo);
    $app->run();  
} catch (Exception $e) {
    echo "<h1>Ошибка приложения</h1>";
    echo "<pre>" . $e->getMessage() . "\n" . $e->getTraceAsString() . "</pre>";
}

ob_end_flush();