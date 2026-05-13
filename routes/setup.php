<?php
if (!isset($_SESSION['user_id'])) {
    header('Location: /auth/login');
    exit;
}

require_once __DIR__ . '/../controllers/UserController.php';
$controller = new UserController();
$controller->setup();
exit;