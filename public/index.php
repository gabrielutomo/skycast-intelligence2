<?php

use Illuminate\Foundation\Application;
use Illuminate\Http\Request;

define('LARAVEL_START', microtime(true));

// FORCE DEBUG MODE & DISPLAY ERRORS
putenv('APP_DEBUG=true');
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);


// FORCE DEBUG MODE (Override Railway)
putenv('APP_DEBUG=true');
$_ENV['APP_DEBUG'] = true;


// Determine if the application is in maintenance mode...
if (file_exists($maintenance = __DIR__.'/../storage/framework/maintenance.php')) {
    require $maintenance;
}

// Register the Composer autoloader...
require __DIR__.'/../vendor/autoload.php';

// Bootstrap Laravel and handle the request...
/** @var Application $app */
$app = require_once __DIR__.'/../bootstrap/app.php';

try {
    try {
    $app->handleRequest(Request::capture());
} catch (\Throwable $e) {
    echo "<div style='background: #f8d7da; color: #721c24; padding: 20px; font-family: monospace;'>";
    echo "<h1>💥 FINAL DEBUGGER 💥</h1>";
    echo "<h3>" . $e->getMessage() . "</h3>";
    echo "<strong>File:</strong> " . $e->getFile() . ":" . $e->getLine() . "<br>";
    echo "<pre>" . $e->getTraceAsString() . "</pre>";
    echo "</div>";
    die();
}
} catch (\Throwable $e) {
    echo "<div style='background: #f8d7da; color: #721c24; padding: 20px; font-family: monospace;'>";
    echo "<h1>💥 FORCED DEBUG ERROR (LEVEL 3) 💥</h1>";
    echo "<h3>" . $e->getMessage() . "</h3>";
    echo "<strong>File:</strong> " . $e->getFile() . ":" . $e->getLine() . "<br>";
    echo "<pre>" . $e->getTraceAsString() . "</pre>";
    echo "</div>";
    die();
}

