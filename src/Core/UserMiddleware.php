<?php
namespace Core;

use Models\User;

class UserMiddleware {
    public function handle() {
        if (!isset($_SESSION['user_id'])) {
            header('Location: /login');
            exit;
        }
        $userModel = new User();
        $user = $userModel->findById($_SESSION['user_id']);
        if (!$user || $user['is_admin']) {
            http_response_code(403);
            require_once __DIR__ . '/../Views/403.php';
            exit;
        }
    }
}