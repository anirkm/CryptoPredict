<?php
namespace Controllers;

use Models\User;
use Models\UserTrades;
use Models\Crypto;
use Core\Database;
use PDO;

class AdminController extends BaseController
{
    private $userModel;
    private $userTradesModel;
    private $cryptoModel;
    private $db;

    public function __construct()
    {
        parent::__construct(); 
        $this->userModel = new User();
        $this->userTradesModel = new UserTrades();
        $this->cryptoModel = new Crypto();
        $this->db = (new Database())->getConnection();
    }

    public function dashboard()
    {
        $users = $this->userModel->getAllUsers();

        $stmt = $this->db->prepare("
            SELECT l.*, u.email 
            FROM login_history l
            JOIN users u ON l.user_id = u.id
            ORDER BY l.timestamp DESC
            LIMIT 10
        ");
        $stmt->execute();
        $loginHistory = $stmt->fetchAll(PDO::FETCH_ASSOC);

        // Récupère le nombre de transactions récentes
        $stmt = $this->db->prepare("
            SELECT COUNT(*) 
            FROM trades 
            WHERE created_at > NOW() - INTERVAL '24 HOURS'
        ");
        $stmt->execute();
        $recentTradesCount = $stmt->fetchColumn();

        // Récupère le volume total des transactions
        $stmt = $this->db->prepare("
            SELECT SUM(amount * price) 
            FROM trades
        ");
        $stmt->execute();
        $totalTradeVolume = $stmt->fetchColumn() ?: 0;

        // Récupère le nombre de nouveaux utilisateurs des 30 derniers jours
        $stmt = $this->db->prepare("
            SELECT COUNT(*) 
            FROM users 
            WHERE created_at > NOW() - INTERVAL '30 DAYS'
        ");
        $stmt->execute();
        $newUsersCount = $stmt->fetchColumn();

        // Récupère le nombre d'utilisateurs actifs des dernières 24 heures
        $stmt = $this->db->prepare("
            SELECT COUNT(DISTINCT user_id) 
            FROM login_history 
            WHERE timestamp > NOW() - INTERVAL '24 HOURS'
        ");
        $stmt->execute();
        $activeUsersCount = $stmt->fetchColumn();

        // Récupère le pourcentage de croissance des utilisateurs
        $stmt = $this->db->prepare("
            SELECT 
                COUNT(*) as current_count,
                (SELECT COUNT(*) FROM users WHERE created_at < NOW() - INTERVAL '30 DAYS') as previous_count
            FROM users
        ");
        $stmt->execute();
        $userCounts = $stmt->fetch(PDO::FETCH_ASSOC);
        $userGrowthPercentage = 0;
        if ($userCounts['previous_count'] > 0) {
            $userGrowthPercentage = round((($userCounts['current_count'] - $userCounts['previous_count']) / $userCounts['previous_count']) * 100);
        }

        // Récupère le pourcentage de croissance du volume des transactions
        $stmt = $this->db->prepare("
            SELECT 
                COALESCE(SUM(amount * price), 0) as current_volume
            FROM trades 
            WHERE created_at > NOW() - INTERVAL '30 DAYS'
        ");
        $stmt->execute();
        $currentVolume = $stmt->fetchColumn();

        $stmt = $this->db->prepare("
            SELECT 
                COALESCE(SUM(amount * price), 0) as previous_volume
            FROM trades 
            WHERE created_at BETWEEN NOW() - INTERVAL '60 DAYS' AND NOW() - INTERVAL '30 DAYS'
        ");
        $stmt->execute();
        $previousVolume = $stmt->fetchColumn();

        $volumeGrowthPercentage = 0;
        if ($previousVolume > 0) {
            $volumeGrowthPercentage = round((($currentVolume - $previousVolume) / $previousVolume) * 100);
        }

        // Récupère les données d'activité des utilisateurs pour le graphique (7 derniers jours)
        $userActivityData = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = date('Y-m-d', strtotime("-$i days"));
            $nextDate = date('Y-m-d', strtotime("-" . ($i - 1) . " days"));

            $stmt = $this->db->prepare("
                SELECT COUNT(DISTINCT user_id) 
                FROM login_history 
                WHERE timestamp >= :start_date AND timestamp < :end_date
            ");
            $stmt->execute([
                'start_date' => $date,
                'end_date' => $nextDate
            ]);
            $activeUsers = $stmt->fetchColumn();

            $userActivityData[] = [
                'date' => date('d/m', strtotime($date)),
                'active_users' => $activeUsers
            ];
        }

        // Récupère les données du volume des transactions pour le graphique (7 derniers jours)
        $tradeVolumeData = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = date('Y-m-d', strtotime("-$i days"));
            $nextDate = date('Y-m-d', strtotime("-" . ($i - 1) . " days"));

            $stmt = $this->db->prepare("
                SELECT COALESCE(SUM(amount * price), 0) 
                FROM trades 
                WHERE created_at >= :start_date AND created_at < :end_date
            ");
            $stmt->execute([
                'start_date' => $date,
                'end_date' => $nextDate
            ]);
            $volume = $stmt->fetchColumn();

            $tradeVolumeData[] = [
                'date' => date('d/m', strtotime($date)),
                'volume' => $volume
            ];
        }

        // Affiche la vue du tableau de bord avec les données
        $this->render('admin/dashboard', [
            'users' => $users,
            'loginHistory' => $loginHistory,
            'recentTradesCount' => $recentTradesCount,
            'totalTradeVolume' => $totalTradeVolume,
            'newUsersCount' => $newUsersCount,
            'activeUsersCount' => $activeUsersCount,
            'userGrowthPercentage' => $userGrowthPercentage,
            'volumeGrowthPercentage' => $volumeGrowthPercentage,
            'userActivityData' => json_encode($userActivityData),
            'tradeVolumeData' => json_encode($tradeVolumeData)
        ]);
    }

    public function viewUser($userId = null)
    {
        // Récupère l'ID de l'utilisateur à partir du paramètre de la route s'il n'est pas fourni
        if ($userId === null) {
            $userId = $this->getRouteParam(1);
        }

        if (!$userId) {
            $_SESSION['error'] = "Utilisateur non trouvé.";
            header('Location: /admin/dashboard');
            exit;
        }

        // Récupère les détails de l'utilisateur ciblé (pas l'utilisateur connecté)
        $targetUser = $this->userModel->findById($userId);

        if (!$targetUser) {
            $_SESSION['error'] = "Utilisateur non trouvé.";
            header('Location: /admin/dashboard');
            exit;
        }

        // Récupère les transactions récentes
        $stmt = $this->db->prepare("
            SELECT t.*, c.mapped_instrument, c.base_quote 
            FROM trades t
            LEFT JOIN crypto c ON t.crypto_id = c.id
            WHERE t.user_id = :user_id
            ORDER BY t.created_at DESC
            LIMIT 5
        ");
        $stmt->execute(['user_id' => $userId]);
        $trades = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $loginHistory = $this->userModel->getLoginHistoryForUser($userId);
        $apiKeys = $this->userModel->getApiKeysForUser($userId);

        // Récupère les statistiques des transactions
        $stmt = $this->db->prepare("
            SELECT COUNT(*) as total_trades
            FROM trades
            WHERE user_id = :user_id
        ");
        $stmt->execute(['user_id' => $userId]);
        $totalTrades = $stmt->fetchColumn();

        $stmt = $this->db->prepare("
            SELECT 
                SUM(CASE WHEN type = 'buy' THEN amount * price ELSE 0 END) as total_bought,
                SUM(CASE WHEN type = 'sell' THEN amount * price ELSE 0 END) as total_sold
            FROM trades
            WHERE user_id = :user_id
        ");
        $stmt->execute(['user_id' => $userId]);
        $tradeTotals = $stmt->fetch(PDO::FETCH_ASSOC);

        $totalBought = $tradeTotals['total_bought'] ?: 0;
        $totalSold = $tradeTotals['total_sold'] ?: 0;
        $netProfit = $totalSold - $totalBought;

        // Récupère le nombre de transactions réussies
        $stmt = $this->db->prepare("
            SELECT COUNT(*) 
            FROM trades
            WHERE user_id = :user_id AND type = 'sell'
        ");
        $stmt->execute(['user_id' => $userId]);
        $successfulTrades = $stmt->fetchColumn();

        $stmt = $this->db->prepare("
            SELECT c.mapped_instrument, c.base_quote, COUNT(*) as trade_count
            FROM trades t
            JOIN crypto c ON t.crypto_id = c.id
            WHERE t.user_id = :user_id
            GROUP BY c.id, c.mapped_instrument, c.base_quote
            ORDER BY trade_count DESC
            LIMIT 3
        ");
        $stmt->execute(['user_id' => $userId]);
        $favoriteCryptos = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $this->render('admin/user_details', [
            'targetUser' => $targetUser, 
            'trades' => $trades,
            'loginHistory' => $loginHistory,
            'apiKeys' => $apiKeys,
            'totalTrades' => $totalTrades,
            'totalBought' => $totalBought,
            'totalSold' => $totalSold,
            'netProfit' => $netProfit,
            'successfulTrades' => $successfulTrades,
            'favoriteCryptos' => $favoriteCryptos
        ]);
    }

    public function viewUserTrades($userId = null)
    {
        // Récupère l'ID de l'utilisateur à partir du paramètre de la route s'il n'est pas fourni
        if ($userId === null) {
            $userId = $this->getRouteParam(1);
        }

        if (!$userId) {
            $_SESSION['error'] = "Utilisateur non trouvé.";
            header('Location: /admin/dashboard');
            exit;
        }

        // Récupère les détails de l'utilisateur ciblé (pas l'utilisateur connecté)
        $targetUser = $this->userModel->findById($userId);

        if (!$targetUser) {
            $_SESSION['error'] = "Utilisateur non trouvé.";
            header('Location: /admin/dashboard');
            exit;
        }

        // Récupère toutes les transactions de l'utilisateur
        $stmt = $this->db->prepare("
            SELECT t.*, c.mapped_instrument, c.base_quote 
            FROM trades t
            LEFT JOIN crypto c ON t.crypto_id = c.id
            WHERE t.user_id = :user_id
            ORDER BY t.created_at DESC
        ");
        $stmt->execute(['user_id' => $userId]);
        $trades = $stmt->fetchAll(PDO::FETCH_ASSOC);

        // Récupère les statistiques des transactions
        $stmt = $this->db->prepare("
            SELECT 
                COUNT(*) as total_trades,
                COUNT(CASE WHEN type = 'buy' THEN 1 END) as buy_trades,
                COUNT(CASE WHEN type = 'sell' THEN 1 END) as sell_trades,
                SUM(CASE WHEN type = 'buy' THEN amount * price ELSE 0 END) as total_bought,
                SUM(CASE WHEN type = 'sell' THEN amount * price ELSE 0 END) as total_sold
            FROM trades
            WHERE user_id = :user_id
        ");
        $stmt->execute(['user_id' => $userId]);
        $tradeStats = $stmt->fetch(PDO::FETCH_ASSOC);

        $this->render('admin/user_trades', [
            'targetUser' => $targetUser,
            'trades' => $trades,
            'tradeStats' => $tradeStats
        ]);
    }

    public function banUser()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $userId = $_POST['user_id'] ?? null;

            if ($userId) {
                $this->userModel->lockAccount($userId);
                $_SESSION['message'] = "Utilisateur bloqué avec succès.";
            } else {
                $_SESSION['error'] = "ID utilisateur invalide.";
            }
        }

        header('Location: ' . ($_SERVER['HTTP_REFERER'] ?? '/admin/dashboard'));
        exit;
    }

    public function unbanUser()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $userId = $_POST['user_id'] ?? null;

            if ($userId) {
                $this->userModel->unlockAccount($userId);
                $_SESSION['message'] = "Utilisateur débloqué avec succès.";
            } else {
                $_SESSION['error'] = "ID utilisateur invalide.";
            }
        }

        header('Location: ' . ($_SERVER['HTTP_REFERER'] ?? '/admin/dashboard'));
        exit;
    }

    public function toggleAdmin()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $userId = $_POST['user_id'] ?? null;
            if ($userId && $userId != ($_SESSION['user_id'] ?? null)) {
                $targetUser = $this->userModel->findById($userId);
                if (!$targetUser) {
                    $_SESSION['error'] = "Utilisateur non trouvé.";
                    header('Location: /admin/dashboard');
                    exit;
                }

                $newStatus = !$targetUser['is_admin'];
                $result = $this->userModel->setAdminStatus($userId, $newStatus);

                if ($result) {
                    $_SESSION['message'] = $newStatus
                        ? "Droits administrateur accordés avec succès."
                        : "Droits administrateur retirés avec succès.";
                } else {
                    $_SESSION['error'] = "Échec de la modification des droits administrateur.";
                }
            } else {
                $_SESSION['error'] = "ID utilisateur invalide ou vous ne pouvez pas modifier vos propres droits.";
            }

            header('Location: /admin/user/' . $userId);
            exit;
        } else {
            http_response_code(405);
            echo "Méthode non autorisée";
        }
    }

    public function resetPassword()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $userId = $_POST['user_id'] ?? null;
            if ($userId) {
                $newPassword = $this->generateRandomPassword();
                $result = $this->userModel->resetPassword($userId, $newPassword);

                if ($result) {
                    $_SESSION['message'] = "Mot de passe réinitialisé avec succès. Nouveau mot de passe: " . $newPassword;
                } else {
                    $_SESSION['error'] = "Échec de la réinitialisation du mot de passe.";
                }
            } else {
                $_SESSION['error'] = "ID utilisateur invalide.";
            }

            header('Location: /admin/user/' . $userId);
            exit;
        } else {
            http_response_code(405);
            echo "Méthode non autorisée";
        }
    }

    public function resetAttempts()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $userId = $_POST['user_id'] ?? null;
            if ($userId) {
                $result = $this->userModel->resetFailedAttempts($userId);

                if ($result) {
                    $_SESSION['message'] = "Tentatives de connexion réinitialisées avec succès.";
                } else {
                    $_SESSION['error'] = "Échec de la réinitialisation des tentatives de connexion.";
                }
            } else {
                $_SESSION['error'] = "ID utilisateur invalide.";
            }

            header('Location: /admin/user/' . $userId);
            exit;
        } else {
            http_response_code(405);
            echo "Méthode non autorisée";
        }
    }

    public function createApiKey()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $userId = $_POST['user_id'] ?? null;
            if ($userId) {
                $keyName = filter_input(INPUT_POST, 'key_name', FILTER_SANITIZE_STRING) ?: 'Admin Generated Key';
                $permissions = $_POST['permissions'] ?? ['read'];
                $ipWhitelist = filter_input(INPUT_POST, 'ip_whitelist', FILTER_SANITIZE_STRING);
                $expiration = filter_input(INPUT_POST, 'expiration', FILTER_SANITIZE_STRING);

                $apiKey = $this->generateApiKey();
                $metadata = [
                    'created_by' => 'admin',
                    'admin_id' => $_SESSION['user_id'] ?? null,
                    'ip_whitelist' => $ipWhitelist ? explode(',', $ipWhitelist) : null,
                    'expiration' => $expiration ?: null
                ];
                $permissionsJson = json_encode($permissions);

                $result = $this->userModel->createApiKey($userId, $apiKey, $keyName, $permissionsJson, json_encode($metadata));

                if ($result) {
                    $_SESSION['message'] = "Clé API créée avec succès.";
                    $_SESSION['new_api_key'] = $apiKey;
                } else {
                    $_SESSION['error'] = "Échec de la création de la clé API.";
                }
            } else {
                $_SESSION['error'] = "ID utilisateur invalide.";
            }

            header('Location: /admin/user/' . $userId);
            exit;
        } else {
            http_response_code(405);
            echo "Méthode non autorisée";
        }
    }

    public function deactivateApiKey()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $keyId = $_POST['key_id'] ?? null;
            $userId = $this->userModel->getUserIdByApiKeyId($keyId);

            if ($keyId && $userId) {
                $result = $this->userModel->setApiKeyStatus($keyId, false);

                if ($result) {
                    $_SESSION['message'] = "Clé API désactivée avec succès.";
                } else {
                    $_SESSION['error'] = "Échec de la désactivation de la clé API.";
                }
            } else {
                $_SESSION['error'] = "ID de clé API invalide.";
            }

            header('Location: /admin/user/' . $userId);
            exit;
        } else {
            http_response_code(405);
            echo "Méthode non autorisée";
        }
    }

    public function activateApiKey()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $keyId = $_POST['key_id'] ?? null;
            $userId = $this->userModel->getUserIdByApiKeyId($keyId);

            if ($keyId && $userId) {
                $result = $this->userModel->setApiKeyStatus($keyId, true);

                if ($result) {
                    $_SESSION['message'] = "Clé API activée avec succès.";
                } else {
                    $_SESSION['error'] = "Échec de l'activation de la clé API.";
                }
            } else {
                $_SESSION['error'] = "ID de clé API invalide.";
            }

            header('Location: /admin/user/' . $userId);
            exit;
        } else {
            http_response_code(405);
            echo "Méthode non autorisée";
        }
    }

    public function deleteApiKey()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $keyId = $_POST['key_id'] ?? null;
            $userId = $this->userModel->getUserIdByApiKeyId($keyId);

            if ($keyId && $userId) {
                $result = $this->userModel->deleteApiKey($keyId);

                if ($result) {
                    $_SESSION['message'] = "Clé API supprimée avec succès.";
                } else {
                    $_SESSION['error'] = "Échec de la suppression de la clé API.";
                }
            } else {
                $_SESSION['error'] = "ID de clé API invalide.";
            }

            header('Location: /admin/user/' . $userId);
            exit;
        } else {
            http_response_code(405);
            echo "Méthode non autorisée";
        }
    }

    private function getRouteParam($position)
    {
        $uri = $_SERVER['REQUEST_URI'];
        $parts = explode('/', trim($uri, '/'));
        return isset($parts[$position]) ? $parts[$position] : null;
    }

    private function generateRandomPassword($length = 12)
    {
        $chars = 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789!@#$%^&*()';
        $password = '';
        for ($i = 0; $i < $length; $i++) {
            $password .= $chars[rand(0, strlen($chars) - 1)];
        }
        return $password;
    }

    private function generateApiKey()
    {
        return bin2hex(random_bytes(32));
    }
}