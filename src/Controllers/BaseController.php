<?php
namespace Controllers;

use Models\User; 

class BaseController
{
    protected $user;

    public function __construct()
    {
        if (isset($_SESSION['user_id'])) {
            $userModel = new User();
            $this->user = $userModel->findById($_SESSION['user_id']);
        } else {
            $this->user = null; 
        }
    }

    protected function render($view, $data = [])
    {
        $data['user'] = $this->user;
        extract($data);
        require_once __DIR__ . '/../Views/' . $view . '.php';
    }

    protected function redirect($url)
    {
        header('Location: ' . $url);
        exit;
    }
}