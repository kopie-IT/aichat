<?php
require_once __DIR__ . '/../models/UserModel.php';
require_once __DIR__ . '/../utils/Logger.php';

class AuthController {
    private $userModel;

    public function __construct() {
        $this->userModel = new UserModel();
    }

    public function login() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
                http_response_code(403);
                echo json_encode(['success' => false, 'message' => 'CSRF validation failed']);
                exit;
            }

            $email = filter_var($_POST['email'], FILTER_SANITIZE_EMAIL);
            $password = $_POST['password'];

            $user = $this->userModel->getUserByEmail($email);
            if ($user && password_verify($password, $user['password'])) {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user_name'] = $user['name'];
                $_SESSION['user_role'] = $user['role'];

                if ($user['role'] === 'admin') {
                    Logger::adminActivity('login', $user['id'], 'Admin logged in');
                }
                echo json_encode(['success' => true, 'redirect' => '/setup']);
                exit;
            }
            echo json_encode(['success' => false, 'message' => 'Invalid credentials']);
            exit;
        }

        require __DIR__ . '/../views/login.php';
    }

    public function logout() {
        if (isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'admin') {
            Logger::adminActivity('logout', $_SESSION['user_id'], 'Admin logged out');
        }
        session_destroy();
        header('Location: /auth/login');
        exit;
    }
}