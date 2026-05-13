<?php
if (!isset($_SESSION['user_id'])) {
    header('Location: /auth/login');
    exit;
}

require_once __DIR__ . '/../controllers/UserController.php';
$controller = new UserController();

$action = isset($urlParts[1]) ? $urlParts[1] : 'dashboard';

if (method_exists($controller, $action)) {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
            http_response_code(403);
            die(json_encode(['success' => false, 'message' => 'CSRF validation failed']));
        }
    }
    call_user_func_array([$controller, $action], array_slice($urlParts, 2));
} else {
    http_response_code(404);
    echo "404 - Dashboard Route Not Found";
}
