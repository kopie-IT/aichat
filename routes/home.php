<?php
if (isset($_SESSION['user_id'])) {
    if ($_SESSION['user_role'] === 'admin') {
        header('Location: /admin');
    } else {
        header('Location: /setup');
    }
} else {
    header('Location: /auth/login');
}
exit;
