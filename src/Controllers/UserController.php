<?php
namespace Controllers;

use Models\User;
use Models\UserTrades;
use Models\Crypto;
use Models\Dashboard;
use Core\Database;
use Exception;
use PDO;

class UserController extends BaseController
{
    private $userModel;
    private $userTrades;
    private $crypto;
    private $dashboard;
    private $db;

    public function __construct()
    {
        parent::__construct();
        $this->userModel = new User();
        $this->userTrades = new UserTrades();
        $this->crypto = new Crypto();
        $this->dashboard = new Dashboard();
        $this->db = (new Database())->getConnection();
    }

    public function index()
    {
        $this->render('home');
    }

    public function showUser($id)
    {
        echo "Affichage de l'utilisateur avec l'ID : $id";
    }

    public function dashboardUser()
    {
        if (!$this->user || !isset($this->user['id'])) {
            $_SESSION['error'] = "You must be logged in to view your dashboard.";
            header('Location: /login');
            exit;
        }

        try {
            $userId = $this->user['id'];
            
            // Récupérer les données du portefeuille
            $portfolioData = $this->dashboard->getUserPortfolio($userId);
            $portfolioValue = $portfolioData['portfolio_value'];
            $holdings = $portfolioData['holdings'];
            
            // Récupérer les statistiques de trading
            $tradingStats = $this->dashboard->getUserTradingStats($userId);
            
            // Préparer les données utilisateur pour la vue
            $userData = [
                'portfolio_value' => $portfolioValue,
                'profit_factor' => $tradingStats['profit_factor'],
                'win_rate' => $tradingStats['win_rate'],
                'profitable_trades' => $tradingStats['profitable_trades'],
                'loss_trades' => $tradingStats['loss_trades']
            ];
            
            // Récupérer l'historique du portefeuille pour le graphique
            $portfolioHistory = $this->dashboard->getPortfolioHistory($userId);
            
            // Récupérer les trades récents
            $recentTrades = $this->dashboard->getRecentTrades($userId, 3);
            $tradeData = $this->dashboard->formatTradeData($recentTrades);
            
            // Récupérer les meilleurs traders
            $topTraders = $this->dashboard->getTopTraders(5);
            $traderData = $this->dashboard->formatTraderData($topTraders);
            
            // Récupérer les actifs les plus performants
            $topAssets = $this->dashboard->getTopPerformingAssets(5);
            $assetData = $this->dashboard->formatAssetData($topAssets);
            
            // Afficher la vue du tableau de bord avec toutes les données
            $this->render('user/UserDashboard', [
                'userData' => $userData,
                'portfolioHistory' => $portfolioHistory,
                'trades' => $tradeData,
                'traders' => $traderData,
                'assets' => $assetData,
                'holdings' => $holdings
            ]);

        } catch (Exception $e) {
            throw new Exception($e);
        }
    }


    public function profileUser()
    {
        if (!$this->user || !isset($this->user['id'])) {
            $_SESSION['error'] = "Vous devez être connecté pour voir votre profil.";
            header('Location: /login');
            exit;
        }

        try {
            $userId = $this->user['id'];

            // Récupérer les paramètres de pagination et de filtrage
            $page = isset($_GET['page']) ? max(1, intval($_GET['page'])) : 1;
            $limit = isset($_GET['limit']) ? max(5, min(50, intval($_GET['limit']))) : 10;
            $type = isset($_GET['type']) && in_array($_GET['type'], ['buy', 'sell']) ? $_GET['type'] : null;

            // Récupérer les statistiques de trading avec vérification des erreurs
            $totalTrades = $this->userTrades->countTradesByUser($userId);
            if ($totalTrades === false) {
                throw new Exception("Impossible de récupérer le nombre total de trades.");
            }

            $netProfit = $this->userTrades->calculateNetProfitForUser($userId);
            if ($netProfit === false) {
                throw new Exception("Impossible de calculer le profit net.");
            }

            $lastTrade = $this->userTrades->getLastTradeForUser($userId);
            $lastTradeDate = $lastTrade ? date('d M Y', strtotime($lastTrade['created_at'])) : 'N/A';

            $successfulTrades = $this->userTrades->countSuccessfulTradesByUser($userId);
            if ($successfulTrades === false) {
                throw new Exception("Impossible de compter les trades réussis.");
            }
            $successRate = $totalTrades > 0 ? round(($successfulTrades / $totalTrades) * 100) : 0;

            // Récupérer les trades récents pour la section supérieure
            $recentTrades = $this->userTrades->getRecentTradesForUser($userId, 5);
            if ($recentTrades === false) {
                throw new Exception("Impossible de récupérer les trades récents.");
            }

            // Récupérer les trades paginés pour la section historique
            $paginatedTrades = $this->userTrades->getPaginatedTradesByUserId($userId, $page, $limit, $type);
            if ($paginatedTrades === false) {
                throw new Exception("Impossible de récupérer les trades paginés.");
            }

            // Récupérer le nombre total pour la pagination
            $totalTradesCount = $this->userTrades->getTradesCountByUserId($userId, $type);
            $totalPages = ceil($totalTradesCount / $limit);

            $favoriteCryptos = $this->userTrades->getFavoriteCryptosForUser($userId, 4);
            if ($favoriteCryptos === false) {
                throw new Exception("Impossible de récupérer les cryptos favorites.");
            }

            // Préparer les données pour la vue
            $profileData = [
                'user' => $this->user,
                'stats' => [
                    'total_trades' => $totalTrades,
                    'net_profit' => $netProfit,
                    'last_trade' => $lastTradeDate,
                    'success_rate' => $successRate
                ],
                'recent_trades' => $recentTrades,
                'paginated_trades' => $paginatedTrades,
                'pagination' => [
                    'current_page' => $page,
                    'total_pages' => $totalPages,
                    'limit' => $limit,
                    'total_trades' => $totalTradesCount,
                    'type' => $type
                ],
                'favorite_cryptos' => $favoriteCryptos,
                'no_trades_message' => ($totalTrades === 0) ? "Vous n'avez pas encore effectué de trades. Commencez dès maintenant !" : null
            ];

            $this->render('user/UserProfile', $profileData);
        } catch (Exception $e) {
            error_log("Erreur dans profileUser: " . $e->getMessage());
            $_SESSION['error'] = "Une erreur est survenue lors du chargement de votre profil. Veuillez réessayer plus tard.";
            header('Location: /user/dashboard');
            exit;
        }
    }

    public function settingsUser()
    {
        // Récupérer les données de l'utilisateur
        $user = $this->userModel->findById($_SESSION['user_id']);

        // Récupérer l'historique de connexion
        $login_history = $this->userModel->getLoginHistoryForUser($_SESSION['user_id'], 5);

        // Récupérer les clés API
        $api_keys = $this->userModel->getApiKeysForUser($_SESSION['user_id']);

        // Afficher la vue des paramètres avec les données
        $this->render('user/UserSettings', [
            'user' => $user,
            'login_history' => $login_history,
            'api_keys' => $api_keys
        ]);
    }

    // Mise à jour du profil
    public function updateProfile()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: /users/settings');
            exit;
        }

        $email = filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL);
        $username = filter_input(INPUT_POST, 'username', FILTER_SANITIZE_STRING);
        $bio = filter_input(INPUT_POST, 'bio', FILTER_SANITIZE_STRING);

        $result = $this->userModel->updateProfile($_SESSION['user_id'], $email, $username, $bio);

        if ($result) {
            $_SESSION['message'] = "Profil mis à jour avec succès.";
        } else {
            $_SESSION['error'] = "Erreur lors de la mise à jour du profil.";
        }

        header('Location: /users/settings');
        exit;
    }

    // Mise à jour de l'avatar
    public function updateAvatar()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: /users/settings');
            exit;
        }

        // Définir le chemin correct pour les uploads
        $uploadDir = dirname(dirname(__DIR__)) . '/public/uploads/avatars/';

        // Afficher un message de débogage pour vérifier le chemin
        error_log("Upload directory path: " . $uploadDir);

        // Vérifier si le dossier existe, sinon le créer avec des permissions correctes
        if (!file_exists($uploadDir)) {
            try {
                if (!mkdir($uploadDir, 0775, true)) {
                    error_log("Failed to create directory: " . $uploadDir);
                    $_SESSION['error'] = "Impossible de créer le répertoire d'upload.";
                    header('Location: /users/settings');
                    exit;
                }
            } catch (Exception $e) {
                error_log("Exception creating directory: " . $e->getMessage());
                $_SESSION['error'] = "Exception lors de la création du répertoire: " . $e->getMessage();
                header('Location: /users/settings');
                exit;
            }
        }

        // Vérifier si le répertoire est accessible en écriture
        if (!is_writable($uploadDir)) {
            error_log("Directory not writable: " . $uploadDir);
            $_SESSION['error'] = "Le répertoire d'upload n'est pas accessible en écriture.";
            header('Location: /users/settings');
            exit;
        }

        if (isset($_FILES['avatar']) && $_FILES['avatar']['error'] === UPLOAD_ERR_OK) {
            // Afficher des informations sur le fichier
            error_log("File name: " . $_FILES['avatar']['name'] . ", Size: " . $_FILES['avatar']['size']);

            $fileInfo = pathinfo($_FILES['avatar']['name']);
            $extension = strtolower($fileInfo['extension']);

            if (!in_array($extension, ['jpg', 'jpeg', 'png', 'gif'])) {
                $_SESSION['error'] = "Le fichier doit être une image (JPG, PNG ou GIF).";
                header('Location: /users/settings');
                exit;
            }

            $filename = uniqid() . '.' . $extension;
            $targetFile = $uploadDir . $filename;

            error_log("Target file path: " . $targetFile);

            if (move_uploaded_file($_FILES['avatar']['tmp_name'], $targetFile)) {
                // Utiliser le bon chemin URL (sans /public)
                $avatarPath = '/uploads/avatars/' . $filename;
                $result = $this->userModel->updateAvatar($_SESSION['user_id'], $avatarPath);

                if ($result) {
                    $_SESSION['message'] = "Photo de profil mise à jour avec succès.";
                } else {
                    error_log("Database update failed for user ID: " . $_SESSION['user_id']);
                    $_SESSION['error'] = "Erreur lors de la mise à jour de la photo de profil dans la base de données.";
                }
            } else {
                $uploadError = error_get_last();
                error_log("Upload failed: " . ($uploadError ? $uploadError['message'] : 'Unknown reason'));
                $_SESSION['error'] = "Erreur lors du téléchargement de l'image. Vérifiez les permissions du serveur.";
            }
        } else {
            $errorMessage = "Erreur upload: ";
            if (!isset($_FILES['avatar'])) {
                $errorMessage .= "Aucun fichier reçu.";
            } else {
                switch ($_FILES['avatar']['error']) {
                    case UPLOAD_ERR_INI_SIZE:
                        $errorMessage .= "Le fichier dépasse la taille maximale autorisée par PHP.";
                        break;
                    case UPLOAD_ERR_FORM_SIZE:
                        $errorMessage .= "Le fichier dépasse la taille maximale autorisée par le formulaire.";
                        break;
                    case UPLOAD_ERR_PARTIAL:
                        $errorMessage .= "Le fichier n'a été que partiellement téléchargé.";
                        break;
                    case UPLOAD_ERR_NO_FILE:
                        $errorMessage .= "Aucun fichier n'a été téléchargé.";
                        break;
                    default:
                        $errorMessage .= "Erreur inconnue (code: " . $_FILES['avatar']['error'] . ")";
                }
            }
            error_log($errorMessage);
            $_SESSION['error'] = "Aucun fichier sélectionné ou erreur de téléchargement.";
        }

        header('Location: /users/settings');
        exit;
    }

    // Mise à jour du mot de passe
    public function updatePassword()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: /users/settings');
            exit;
        }

        $currentPassword = $_POST['current_password'] ?? '';
        $newPassword = $_POST['new_password'] ?? '';
        $confirmPassword = $_POST['confirm_password'] ?? '';

        if (empty($currentPassword) || empty($newPassword) || empty($confirmPassword)) {
            $_SESSION['error'] = "Tous les champs sont obligatoires.";
            header('Location: /users/settings');
            exit;
        }

        if ($newPassword !== $confirmPassword) {
            $_SESSION['error'] = "Les nouveaux mots de passe ne correspondent pas.";
            header('Location: /users/settings');
            exit;
        }

        if (
            strlen($newPassword) < 8 ||
            !preg_match('/[A-Z]/', $newPassword) ||
            !preg_match('/[a-z]/', $newPassword) ||
            !preg_match('/[0-9]/', $newPassword) ||
            !preg_match('/[^A-Za-z0-9]/', $newPassword)
        ) {
            $_SESSION['error'] = "Le mot de passe ne respecte pas les critères de sécurité.";
            header('Location: /users/settings');
            exit;
        }

        $user = $this->userModel->findById($_SESSION['user_id']);

        if (!password_verify($currentPassword, $user['password'])) {
            $_SESSION['error'] = "Le mot de passe actuel est incorrect.";
            header('Location: /users/settings');
            exit;
        }

        $hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);
        $result = $this->userModel->updatePassword($_SESSION['user_id'], $hashedPassword);

        if ($result) {
            $_SESSION['message'] = "Mot de passe mis à jour avec succès.";
        } else {
            $_SESSION['error'] = "Erreur lors de la mise à jour du mot de passe.";
        }

        header('Location: /users/settings');
        exit;
    }

    // Gestion des clés API
    public function createApiKey()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: /users/settings');
            exit;
        }

        $keyName = filter_input(INPUT_POST, 'key_name', FILTER_SANITIZE_STRING);
        $permissions = $_POST['permissions'] ?? ['read'];

        $apiKey = bin2hex(random_bytes(32));
        $result = $this->userModel->createApiKey($_SESSION['user_id'], $apiKey, $keyName, json_encode($permissions));

        if ($result) {
            $_SESSION['message'] = "Clé API créée avec succès.";
            $_SESSION['new_api_key'] = $apiKey;
        } else {
            $_SESSION['error'] = "Erreur lors de la création de la clé API.";
        }

        header('Location: /users/settings');
        exit;
    }

    public function toggleApiKey()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: /users/settings');
            exit;
        }

        $keyId = filter_input(INPUT_POST, 'key_id', FILTER_SANITIZE_NUMBER_INT);
        $status = filter_input(INPUT_POST, 'status', FILTER_VALIDATE_BOOLEAN);

        $userId = $this->userModel->getUserIdByApiKeyId($keyId);
        if ($userId != $_SESSION['user_id']) {
            $_SESSION['error'] = "Vous n'êtes pas autorisé à modifier cette clé API.";
            header('Location: /users/settings');
            exit;
        }

        $result = $this->userModel->setApiKeyStatus($keyId, $status);

        if ($result) {
            $_SESSION['message'] = "Statut de la clé API mis à jour avec succès.";
        } else {
            $_SESSION['error'] = "Erreur lors de la mise à jour du statut de la clé API.";
        }

        header('Location: /users/settings');
        exit;
    }

    public function deleteApiKey()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: /users/settings');
            exit;
        }

        $keyId = filter_input(INPUT_POST, 'key_id', FILTER_SANITIZE_NUMBER_INT);

        $userId = $this->userModel->getUserIdByApiKeyId($keyId);
        if ($userId != $_SESSION['user_id']) {
            $_SESSION['error'] = "Vous n'êtes pas autorisé à supprimer cette clé API.";
            header('Location: /users/settings');
            exit;
        }

        $result = $this->userModel->deleteApiKey($keyId);

        if ($result) {
            $_SESSION['message'] = "Clé API supprimée avec succès.";
        } else {
            $_SESSION['error'] = "Erreur lors de la suppression de la clé API.";
        }

        header('Location: /users/settings');
        exit;
    }

    // Suppression du compte
    public function deleteAccount()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: /users/settings');
            exit;
        }

        $password = $_POST['confirm_password'] ?? '';

        if (empty($password)) {
            $_SESSION['error'] = "Le mot de passe est obligatoire pour supprimer le compte.";
            header('Location: /users/settings');
            exit;
        }
        $userId = $_SESSION['user_id'] ?? null;
        if (!$userId) {
            $_SESSION['error'] = "Utilisateur introuvable.";
            header('Location: /users/settings');
            exit;
        }

        $hashedPassword = $this->userModel->getUserPasswordById($userId);

        if (!password_verify($password, $hashedPassword)) {
            $_SESSION['error'] = "Mot de passe incorrect.";
            header('Location: /users/settings');
            exit;
        }

        $result = $this->userModel->deleteAccount($userId);

        if ($result) {
            session_destroy();
            header('Location: /login?message=account_deleted');
            exit;
        } else {
            $_SESSION['error'] = "Erreur lors de la suppression du compte.";
            header('Location: /users/settings');
            exit;
        }
    }
}
