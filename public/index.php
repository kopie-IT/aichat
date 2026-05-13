<?php
session_start();

require_once __DIR__ . '/../.config.php';
require_once __DIR__ . '/../utils/Logger.php';
require_once __DIR__ . '/../utils/Database.php';

// Generate CSRF token if not exists
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

// Security headers
header("X-Frame-Options: DENY");
header("Content-Security-Policy: default-src 'self' 'unsafe-inline' 'unsafe-eval' https://cdn.tailwindcss.com https://code.jquery.com https://cdnjs.cloudflare.com; img-src 'self' data: blob:;");
header("X-Content-Type-Options: nosniff");
header("X-XSS-Protection: 1; mode=block");

$url = isset($_GET['url']) ? rtrim($_GET['url'], '/') : '';
$urlParts = explode('/', $url);
$baseRoute = $urlParts[0] === '' ? 'home' : $urlParts[0];

$routeFile = __DIR__ . '/../routes/' . $baseRoute . '.php';

if (file_exists($routeFile)) {
    require_once $routeFile;
} else {
    // Try catching general api requests or specific user routes
    http_response_code(404);
    echo "404 - Route Not Found";
}
