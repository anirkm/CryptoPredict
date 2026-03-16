<?php
namespace Controllers;

use Models\User;
use PHPMailer\PHPMailer\PHPMailer;

class AuthController extends BaseController
{
    private $userModel;

    public function __construct()
    {
        parent::__construct();
        $this->userModel = new User();
    }

    // Affiche la page de connexion
    public function login()
    {
        $error = $_SESSION['error'] ?? null;
        unset($_SESSION['error']);
        $this->render('auth/login', ['error' => $error]);
    }

    // Traite la tentative de connexion
    public function doLogin()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: /login');
            exit;
        }

        $email = filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL);
        $password = $_POST['password'] ?? '';

        if (empty($email) || empty($password)) {
            $_SESSION['error'] = "Email et mot de passe sont requis.";
            header('Location: /login');
            exit;
        }

        $user = $this->userModel->findByEmail($email);
        if (!$user) {
            $_SESSION['error'] = "Email ou mot de passe incorrect.";
            header('Location: /login');
            exit;
        }

        if ($user['is_locked']) {
            $_SESSION['error'] = "Votre compte est verrouillé. Contactez le support.";
            header('Location: /login');
            exit;
        }

        if (password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $this->userModel->resetFailedAttempts($user['id']);

            // Enregistre les informations de connexion de l'utilisateur
            $device = $this->getDeviceInfo();
            $browser = $_SERVER['HTTP_USER_AGENT'] ?? 'Navigateur inconnu';
            $location = $this->getLocationFromIP($_SERVER['REMOTE_ADDR']);
            $this->userModel->recordLogin($user['id'], $_SERVER['REMOTE_ADDR'], $device, $browser, $location);

            $_SESSION['success'] = "Connexion réussie. Bienvenue !";

            // Redirige selon le rôle de l'utilisateur
            if ($user['is_admin']) {
                header('Location: /admin/dashboard');
            } else {
                header('Location: /users/dashboard');
            }
            exit;
        } else {
            // Gestion des tentatives échouées
            $attempts = $user['failed_attempts'] + 1;
            $this->userModel->updateFailedAttempts($user['id'], $attempts);
            if ($attempts >= 5) {
                $this->userModel->lockAccount($user['id']);
                $_SESSION['error'] = "Trop de tentatives échouées. Votre compte est verrouillé.";
            } else {
                $_SESSION['error'] = "Email ou mot de passe incorrect.";
            }
            header('Location: /login');
            exit;
        }
    }

    // Affiche la page d'inscription
    public function register()
    {
        $error = $_SESSION['error'] ?? null;
        unset($_SESSION['error']);
        $this->render('auth/register', ['error' => $error]);
    }

    // Traite l'inscription
    public function doRegister()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: /register');
            exit;
        }

        $email = filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL);
        $username = filter_input(INPUT_POST, 'username', FILTER_SANITIZE_STRING);
        $password = $_POST['password'] ?? '';
        $confirmPassword = $_POST['confirm_password'] ?? '';

        // Validation des champs
        if (empty($email) || empty($password) || empty($confirmPassword)) {
            $_SESSION['error'] = "Tous les champs sont requis.";
            header('Location: /register');
            exit;
        }

        if ($password !== $confirmPassword) {
            $_SESSION['error'] = "Les mots de passe ne correspondent pas.";
            header('Location: /register');
            exit;
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $_SESSION['error'] = "L'email est invalide.";
            header('Location: /register');
            exit;
        }

        // Définit un nom d'utilisateur par défaut si non fourni
        $username = empty($username) ? explode('@', $email)[0] : $username;

        // Tente de créer un nouvel utilisateur
        $userId = $this->userModel->createWithUsername($email, $password, $username);
        if ($userId) {
            $_SESSION['success'] = "Inscription réussie. Vous pouvez maintenant vous connecter.";
            header('Location: /login');
            exit;
        } else {
            $_SESSION['error'] = "Cet email est déjà utilisé.";
            header('Location: /register');
            exit;
        }
    }

    // Récupère les informations de l'appareil
    private function getDeviceInfo()
    {
        $userAgent = $_SERVER['HTTP_USER_AGENT'] ?? '';
        if (strpos($userAgent, 'iPhone') !== false)
            return 'iPhone';
        if (strpos($userAgent, 'iPad') !== false)
            return 'iPad';
        if (strpos($userAgent, 'Android') !== false) {
            return strpos($userAgent, 'Mobile') !== false ? 'Téléphone Android' : 'Tablette Android';
        }
        if (strpos($userAgent, 'Windows') !== false)
            return 'PC Windows';
        if (strpos($userAgent, 'Macintosh') !== false)
            return 'Mac';
        if (strpos($userAgent, 'Linux') !== false)
            return 'PC Linux';
        return 'Appareil inconnu';
    }

    // Retourne une "localisation" à partir de l'adresse IP
    private function getLocationFromIP($ip)
    {
        return 'IP : ' . $ip;
    }

    // Affiche la page "mot de passe oublié"
    public function forgotPassword()
    {
        $error = $_SESSION['error'] ?? null;
        unset($_SESSION['error']);
        $this->render('auth/forgot_password', ['error' => $error]);
    }

    // Envoie un lien de réinitialisation par mail
    public function sendResetLink()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: /forgot-password');
            exit;
        }

        $email = filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL);
        $user = $this->userModel->findByEmail($email);
        if ($user) {
            $token = bin2hex(random_bytes(32));
            $this->userModel->storeResetToken($user['id'], $token, date('Y-m-d H:i:s', strtotime('+1 hour')));
            $resetLink = "http://174.138.13.188/reset-password/$token";

            $mail = new PHPMailer(true);
            $mail->IsSMTP();
            $mail->Host = 'smtp.resend.com';
            $mail->SMTPAuth = true;
            $mail->Username = 'resend';
            $mail->Password = 're_KTy6AyAY_DP8CKmHqbLVhSDxQm7gmuhLm';
            $mail->Port = 587;
            $mail->setFrom('saegroupe4@codeine.tv', 'SAE CryptoPredict');
            $mail->addAddress($email);
            $mail->Subject = 'Réinitialisation de votre mot de passe';
            $mail->Body = "Cliquez ici pour réinitialiser votre mot de passe : $resetLink";
            $mail->send();

            $_SESSION['success'] = "Un lien de réinitialisation a été envoyé à votre email.";
            header('Location: /login');
            exit;
        } else {
            $_SESSION['error'] = "Email non trouvé.";
            header('Location: /forgot-password');
            exit;
        }
    }

    // Affiche le formulaire pour entrer un nouveau mot de passe
    public function resetPassword($token)
    {
        $resetData = $this->userModel->findResetToken($token);
        if ($resetData && strtotime($resetData['expires_at']) > time()) {
            $error = $_SESSION['error'] ?? null;
            unset($_SESSION['error']);
            $this->render('auth/reset_password', ['error' => $error, 'token' => $token]);
        } else {
            $_SESSION['error'] = "Lien invalide ou expiré.";
            header('Location: /forgot-password');
            exit;
        }
    }

    // Applique la réinitialisation du mot de passe
    public function doResetPassword($token)
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: /reset-password/' . $token);
            exit;
        }

        $password = $_POST['password'] ?? '';
        $confirmPassword = $_POST['confirm_password'] ?? '';
        if ($password !== $confirmPassword) {
            $_SESSION['error'] = "Les mots de passe ne correspondent pas.";
            header('Location: /reset-password/' . $token);
            exit;
        }

        $resetData = $this->userModel->findResetToken($token);
        if ($resetData && strtotime($resetData['extends_at']) > time()) {
            $this->userModel->updatePassword($resetData['user_id'], password_hash($password, PASSWORD_DEFAULT));
            $this->userModel->deleteResetToken($token);
            $_SESSION['success'] = "Mot de passe réinitialisé. Vous pouvez maintenant vous connecter.";
            header('Location: /login');
            exit;
        } else {
            $_SESSION['error'] = "Lien invalide ou expiré.";
            header('Location: /forgot-password');
            exit;
        }
    }

    // Déconnecte l'utilisateur
    public function logout()
    {
        session_destroy();
        header('Location: /login');
        exit;
    }
}
