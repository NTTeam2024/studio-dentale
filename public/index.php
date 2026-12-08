<?php

use Illuminate\Foundation\Application;
use Illuminate\Http\Request;

define('LARAVEL_START', microtime(true));

/*
|--------------------------------------------------------------------------
| Emergency Debugging & Server Diagnostics
|--------------------------------------------------------------------------
| Enables error display temporarily to diagnose cPanel 500 errors.
*/
ini_set('display_errors', 0);
ini_set('display_startup_errors', 0);
error_reporting(E_ALL & ~E_DEPRECATED & ~E_USER_DEPRECATED);

/*
|--------------------------------------------------------------------------
| Robust Path Discovery for cPanel Split Layouts
|--------------------------------------------------------------------------
| Searches candidate paths for studiodentale_app to locate vendor/autoload.php.
*/
$candidatePaths = [
    dirname(__DIR__, 2) . '/studiodentale_app',
    dirname(__DIR__, 1) . '/studiodentale_app',
    dirname(__DIR__, 2) . '/laravel',
    __DIR__ . '/..',
];

$appDir = null;
foreach ($candidatePaths as $path) {
    if (file_exists($path . '/vendor/autoload.php')) {
        $appDir = realpath($path);
        break;
    }
}

if (!$appDir) {
    http_response_code(500);
    echo "<div style='font-family:sans-serif;padding:30px;max-width:700px;margin:50px auto;border:1px solid #e2e8f0;border-radius:8px;box-shadow:0 4px 6px rgba(0,0,0,0.05);'>";
    echo "<h2 style='color:#e53e3e;margin-top:0;'>Laravel Deployment Path Error</h2>";
    echo "<p>Could not locate <code>vendor/autoload.php</code> in any of the following paths:</p><ul style='background:#f7fafc;padding:15px 30px;border-radius:6px;'>";
    foreach ($candidatePaths as $p) {
        echo "<li>" . htmlspecialchars($p) . "/vendor/autoload.php</li>";
    }
    echo "</ul><p>Please ensure your <code>studiodentale_app</code> folder is uploaded to the root directory.</p></div>";
    exit;
}

// Determine if the application is in maintenance mode...
if (file_exists($maintenance = $appDir . '/storage/framework/maintenance.php')) {
    require $maintenance;
}

// Register the Composer autoloader...
require $appDir . '/vendor/autoload.php';

// Bootstrap Laravel and handle the request...
/** @var Application $app */
$app = require_once $appDir . '/bootstrap/app.php';

// Bind public_path() to the current public directory
if (method_exists($app, 'usePublicPath')) {
    $app->usePublicPath(__DIR__);
}

try {
    $app->handleRequest(Request::capture());
} catch (\Throwable $e) {
    http_response_code(500);
    echo "<div style='font-family:sans-serif;padding:30px;max-width:900px;margin:30px auto;border:1px solid #feb2b2;background:#fff5f5;border-radius:8px;'>";
    echo "<h2 style='color:#c53030;margin-top:0;'>Laravel Server Error (500 Diagnostics)</h2>";
    echo "<p><strong>Error Message:</strong> " . htmlspecialchars($e->getMessage()) . "</p>";
    echo "<p><strong>File:</strong> " . htmlspecialchars($e->getFile()) . " (Line " . $e->getLine() . ")</p>";
    echo "<h4 style='margin-bottom:8px;'>Stack Trace:</h4>";
    echo "<pre style='background:#edf2f7;padding:15px;border-radius:6px;overflow:auto;font-size:13px;max-height:400px;'>" . htmlspecialchars($e->getTraceAsString()) . "</pre>";
    echo "</div>";
}
