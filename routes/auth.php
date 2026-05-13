<?php
require_once __DIR__ . '/../controllers/AuthController.php';
$controller = new AuthController();

$action = isset($urlParts[1]) ? $urlParts[1] : 'login';

if ($action === 'login') {
    $controller->login();
} elseif ($action === 'logout') {
    $controller->logout();
} else {
    http_response_code(404);
    echo "404 - Auth Route Not Found";
}
