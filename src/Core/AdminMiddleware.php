<?php
namespace Core;

use Models\User;

class AdminMiddleware
{
    public function handle()
    {
        if (!isset($_SESSION['user_id'])) {
            header('Location: /login');
            exit;
        }
        $userModel = new User();
        $user = $userModel->findById($_SESSION['user_id']);
        if (!$user || !$user['is_admin'] || $user['is_locked']) {
            http_response_code(403);
            require_once __DIR__ . '/../Views/403.php';
            exit;
        }
    }
}