<?php

use Illuminate\Foundation\Application;
use Illuminate\Http\Request;

define('LARAVEL_START', microtime(true));

// Determine if the application is in maintenance mode...
if (file_exists($maintenance = __DIR__.'/../storage/framework/maintenance.php')) {
    require $maintenance;
}

// Register the Composer autoloader...
require __DIR__.'/../vendor/autoload.php';

// FORCE DEBUG MODE
putenv('APP_DEBUG=true');
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// FORCE DEBUG & ERROR DISPLAY
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

try {
    // Bootstrap Laravel and handle the request...
    /** @var Application $app */
    $app = require_once __DIR__.'/../bootstrap/app.php';

    $app->handleRequest(Request::capture());

} catch (\Throwable $e) {
    echo "<div style='background: #ffebee; color: #b71c1c; padding: 20px; font-family: monospace; border: 2px solid red;'>";
    echo "<h1>☠️ CRITICAL ERROR CAUGHT ☠️</h1>";
    echo "<h3>" . htmlspecialchars($e->getMessage()) . "</h3>";
    echo "<strong>File:</strong> " . $e->getFile() . ":" . $e->getLine() . "<br><br>";
    echo "<pre>" . htmlspecialchars($e->getTraceAsString()) . "</pre>";
    echo "</div>";

    // Try to read the log file
    $logFile = __DIR__.'/../storage/logs/laravel.log';
    if (file_exists($logFile)) {
        echo "<hr><h2>📜 LAST 50 LINES OF LOG:</h2>";
        echo "<pre style='background: #eee; padding: 10px;'>" . htmlspecialchars(implode("", array_slice(file($logFile), -50))) . "</pre>";
    } else {
        echo "<hr><h3>⚠️ Log file not found at: $logFile</h3>";
    }
    
    die();
}

