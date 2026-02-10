<?php

use Illuminate\Foundation\Application;

// DEBUG: Force show errors
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

use Illuminate\Http\Request;

define('LARAVEL_START', microtime(true));

// Determine if the application is in maintenance mode...
if (file_exists($maintenance = __DIR__.'/../storage/framework/maintenance.php')) {
    require $maintenance;
}

// Check for vendor/autoload.php
if (!file_exists(__DIR__.'/../vendor/autoload.php')) {
    die("CRITICAL ERROR: vendor/autoload.php is missing. Composer install failed.");
}

// Register the Composer autoloader...
require __DIR__.'/../vendor/autoload.php';

// Check for bootstrap/app.php
if (!file_exists(__DIR__.'/../bootstrap/app.php')) {
    die("CRITICAL ERROR: bootstrap/app.php is missing.");
}

// Bootstrap Laravel and handle the request...
/** @var Application $app */
$app = require_once __DIR__.'/../bootstrap/app.php';

try {
    $app->handleRequest(Request::capture());
} catch (\Throwable $e) {
    echo "<div style='background: #f8d7da; color: #721c24; padding: 20px; font-family: monospace;'>";
    echo "<h1>💥 FORCED DEBUG ERROR 💥</h1>";
    echo "<h3>" . $e->getMessage() . "</h3>";
    echo "<pre>" . $e->getTraceAsString() . "</pre>";
    echo "</div>";
    die();
}

