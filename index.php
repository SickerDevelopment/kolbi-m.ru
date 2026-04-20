<?php
/**
 * Mattress Shop - Main Entry Point
 * 
 * This is the front controller for the application.
 * All requests are routed through this file.
 * 
 * Public directories accessible from web:
 * - /public - Static assets (CSS, JS, images)
 * - /upload - User uploaded files
 * - /temp - Temporary files
 */

// Define base path
define('BASE_PATH', __DIR__);

// Define public paths
define('PUBLIC_PATH', BASE_PATH . '/public');
define('UPLOAD_PATH', BASE_PATH . '/upload');
define('TEMP_PATH', BASE_PATH . '/temp');

// Error reporting (adjust for production)
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Set timezone
date_default_timezone_set('Europe/Moscow'); // Change to your timezone

// Autoloader (when Composer is installed)
if (file_exists(BASE_PATH . '/vendor/autoload.php')) {
    require_once BASE_PATH . '/vendor/autoload.php';
}

// Basic routing example
$requestUri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

// Remove trailing slash (should be handled by web server, but fallback here)
if ($requestUri !== '/' && substr($requestUri, -1) === '/') {
    $requestUri = rtrim($requestUri, '/');
    header('Location: ' . $requestUri, true, 301);
    exit;
}

// Simple router
switch ($requestUri) {
    case '/':
        // Home page
        echo '<!DOCTYPE html>';
        echo '<html lang="ru">';
        echo '<head>';
        echo '    <meta charset="UTF-8">';
        echo '    <meta name="viewport" content="width=device-width, initial-scale=1.0">';
        echo '    <title>Магазин Матрасов</title>';
        echo '    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>';
        echo '</head>';
        echo '<body>';
        echo '    <h1>Добро пожаловать в магазин матрасов!</h1>';
        echo '    <div x-data="{ count: 0 }">';
        echo '        <p x-text="count"></p>';
        echo '        <button @click="count++">Увеличить</button>';
        echo '    </div>';
        echo '</body>';
        echo '</html>';
        break;
    
    default:
        // 404 for unknown routes
        http_response_code(404);
        echo '<!DOCTYPE html>';
        echo '<html lang="ru">';
        echo '<head>';
        echo '    <meta charset="UTF-8">';
        echo '    <title>404 - Страница не найдена</title>';
        echo '</head>';
        echo '<body>';
        echo '    <h1>404 - Страница не найдена</h1>';
        echo '    <p>Запрашиваемая страница не существует.</p>';
        echo '</body>';
        echo '</html>';
        break;
}
