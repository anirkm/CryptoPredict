<?php
namespace Models;

use Core\Database;
use PDO;
use PDOException;

class Import
{
    private $db;

    public function __construct()
    {
        $this->db = (new Database())->getConnection();
    }

    public function importUsers(array $users, array &$summary)
    {
        foreach ($users as $user) {
            try {
                // Valider les champs obligatoires
                if (empty($user['email'])) {
                    $summary['users']['failed'][] = [
                        'data' => $user,
                        'reason' => 'Email field is missing'
                    ];
                    continue;
                }
                if (empty($user['username'])) {
                    $summary['users']['failed'][] = [
                        'data' => $user,
                        'reason' => 'Username field is missing'
                    ];
                    continue;
                }
                if (empty($user['password'])) {
                    $summary['users']['failed'][] = [
                        'data' => $user,
                        'reason' => 'Password field is missing'
                    ];
                    continue;
                }
                
                // Essayer d'importer l'utilisateur
                $hashed = password_hash($user['password'], PASSWORD_DEFAULT);
                $bio = $user['bio'] ?? '';
                $avatar = $user['avatar'] ?? '/uploads/avatars/default.png';
                $created_at = $user['created_at'] ?? date('Y-m-d H:i:s');
                
                $stmt = $this->db->prepare("
                    INSERT INTO users (id, email, username, password, bio, avatar, created_at)
                    VALUES (:id, :email, :username, :password, :bio, :avatar, :created_at)
                ");
                
                $stmt->execute([
                    'id' => isset($user['id']) ? $user['id'] : null,
                    'email' => $user['email'],
                    'username' => $user['username'],
                    'password' => $hashed,
                    'bio' => $bio,
                    'avatar' => $avatar,
                    'created_at' => $created_at
                ]);
                
                if (empty($user['id'])) {
                    $userId = $this->db->lastInsertId();
                    $user['id'] = $userId;
                }
                
                $summary['users']['success'][] = $user;
                
            } catch (PDOException $e) {
                $summary['users']['failed'][] = [
                    'data' => $user,
                    'reason' => 'Database error: ' . $e->getMessage()
                ];
            }
        }
        
        return $summary;
    }

    public function importTrades(array $trades, array &$summary)
    {
        foreach ($trades as $trade) {
            try {
                // Valider les champs obligatoires
                if (empty($trade['user_id'])) {
                    $summary['trades']['failed'][] = [
                        'data' => $trade,
                        'reason' => 'User ID is missing'
                    ];
                    continue;
                }
                if (empty($trade['crypto_id'])) {
                    $summary['trades']['failed'][] = [
                        'data' => $trade,
                        'reason' => 'Crypto ID is missing'
                    ];
                    continue;
                }
                if (empty($trade['type'])) {
                    $summary['trades']['failed'][] = [
                        'data' => $trade,
                        'reason' => 'Trade type is missing'
                    ];
                    continue;
                }
                if ($trade['type'] !== 'buy' && $trade['type'] !== 'sell') {
                    $summary['trades']['failed'][] = [
                        'data' => $trade,
                        'reason' => 'Invalid trade type (must be "buy" or "sell")'
                    ];
                    continue;
                }
                if (empty($trade['amount']) || !is_numeric($trade['amount']) || $trade['amount'] <= 0) {
                    $summary['trades']['failed'][] = [
                        'data' => $trade,
                        'reason' => 'Amount is missing or invalid'
                    ];
                    continue;
                }
                if (empty($trade['price']) || !is_numeric($trade['price']) || $trade['price'] <= 0) {
                    $summary['trades']['failed'][] = [
                        'data' => $trade,
                        'reason' => 'Price is missing or invalid'
                    ];
                    continue;
                }
                
                // Vérifier si l'utilisateur existe
                $stmt = $this->db->prepare("SELECT COUNT(*) FROM users WHERE id = :user_id");
                $stmt->execute(['user_id' => $trade['user_id']]);
                if ($stmt->fetchColumn() == 0) {
                    $summary['trades']['failed'][] = [
                        'data' => $trade,
                        'reason' => 'User ID does not exist'
                    ];
                    continue;
                }
                
                // Essayer d'importer la transaction
                $created_at = $trade['created_at'] ?? date('Y-m-d H:i:s');
                
                $stmt = $this->db->prepare("
                    INSERT INTO trades (user_id, type, amount, price, crypto_id, created_at)
                    VALUES (:user_id, :type, :amount, :price, :crypto_id, :created_at)
                ");
                
                $stmt->execute([
                    'user_id' => $trade['user_id'],
                    'type' => $trade['type'],
                    'amount' => $trade['amount'],
                    'price' => $trade['price'],
                    'crypto_id' => $trade['crypto_id'],
                    'created_at' => $created_at
                ]);
                
                // Récupérer le nouvel identifiant de la transaction
                if (empty($trade['id'])) {
                    $tradeId = $this->db->lastInsertId();
                    $trade['id'] = $tradeId;
                }
                
                $summary['trades']['success'][] = $trade;
                
            } catch (PDOException $e) {
                $summary['trades']['failed'][] = [
                    'data' => $trade,
                    'reason' => 'Database error: ' . $e->getMessage()
                ];
            }
        }
        
        return $summary;
    }
}