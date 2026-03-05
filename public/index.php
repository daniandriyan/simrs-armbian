<?php
declare(strict_types=1);

// Simple Autoloader PSR-4
spl_autoload_register(function ($class) {
    $base_dir = __DIR__ . '/../';

    // Replace namespace separators with directory separators
    $relative_path = str_replace('\\', '/', $class);
    $parts = explode('/', $relative_path);
    
    // Convert first part to lowercase (App -> app, Modules -> modules)
    if (isset($parts[0])) {
        $parts[0] = strtolower($parts[0]);
    }
    $file = $base_dir . implode('/', $parts) . '.php';

    if (file_exists($file)) {
        require $file;
    }
});

use App\Core\Application;

$app = new Application(dirname(__DIR__));

// Global Helper for sidebar
$GLOBALS['app'] = $app;

// Load Core Routes
require_once __DIR__ . '/../app/Config/routes.php';

$app->run();
