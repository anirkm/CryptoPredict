<?php
namespace Models;

use Core\Database;
use PDO;
use PDOException;

class User
{
    private $db;

    public function __construct()
    {
        $this->db = (new Database())->getConnection();
    }

    /**
     * Récupère tous les utilisateurs sans exposer les mots de passe
     */
    public function getAllUsers()
    {
        $stmt = $this->db->query("SELECT id, email, username, is_admin, is_locked, created_at FROM users");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Trouve un utilisateur par email
     */
    public function findByEmail($email)
    {
        $stmt = $this->db->prepare("SELECT id, email, username, password, is_admin, is_locked, failed_attempts FROM users WHERE email = :email");
        $stmt->execute(['email' => $email]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    /**
     * Trouve un utilisateur par ID
     */
    public function findById($id)
    {
        $stmt = $this->db->prepare("SELECT id, email, username, bio, avatar, is_admin, is_locked, created_at, failed_attempts FROM users WHERE id = :id");
        $stmt->execute(['id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    /**
     * Crée un nouvel utilisateur avec un mot de passe sécurisé
     */
    public function create($email, $password, $isAdmin = false)
    {
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $this->db->prepare("INSERT INTO users (email, password, is_admin) VALUES (:email, :password, :is_admin)");
        return $stmt->execute([
            'email' => $email,
            'password' => $hashedPassword,
            'is_admin' => filter_var($isAdmin, FILTER_VALIDATE_BOOLEAN) ? 'true' : 'false'
        ]);
    }

    /**
     * Crée un nouvel utilisateur avec un nom d'utilisateur
     */
    public function createWithUsername($email, $password, $username, $isAdmin = false)
    {
        try {
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $this->db->prepare("INSERT INTO users (email, username, password, is_admin, avatar) VALUES (:email, :username, :password, :is_admin, :avatar)");
            $stmt->execute([
                'email'     => $email,
                'username'  => $username,
                'password'  => $hashedPassword,
                'is_admin'  => filter_var($isAdmin, FILTER_VALIDATE_BOOLEAN) ? 'true' : 'false',
                'avatar'    => '/uploads/avatars/default.png'
            ]);

            return $this->db->lastInsertId();
        } catch (PDOException $e) {
            if ($e->getCode() === '23505') { // Unique violation
                return false;
            }
            error_log("Database error in createWithUsername: " . $e->getMessage());
            throw $e;
        }
    }

    /**
     * Met à jour le profil d'un utilisateur
     */
    public function updateProfile($id, $email, $username, $bio)
    {
        $stmt = $this->db->prepare("UPDATE users SET email = :email, username = :username, bio = :bio WHERE id = :id");
        return $stmt->execute([
            'email' => $email,
            'username' => $username,
            'bio' => $bio,
            'id' => $id
        ]);
    }

    /**
     * Met à jour l'avatar d'un utilisateur
     */
    public function updateAvatar($id, $avatarPath)
    {
        $stmt = $this->db->prepare("UPDATE users SET avatar = :avatar WHERE id = :id");
        return $stmt->execute([
            'avatar' => $avatarPath,
            'id' => $id
        ]);
    }

    /**
     * Met à jour le nombre de tentatives échouées par ID
     */
    public function updateFailedAttempts($id, $attempts)
    {
        $stmt = $this->db->prepare("UPDATE users SET failed_attempts = :attempts WHERE id = :id");
        return $stmt->execute(['attempts' => $attempts, 'id' => $id]);
    }

    /**
     * Réinitialise les tentatives échouées par ID
     */
    public function resetFailedAttempts($id)
    {
        $stmt = $this->db->prepare("UPDATE users SET failed_attempts = 0 WHERE id = :id");
        return $stmt->execute(['id' => $id]);
    }

    /**
     * Verrouille un compte par ID
     */
    public function lockAccount($id)
    {
        $stmt = $this->db->prepare("UPDATE users SET is_locked = TRUE WHERE id = :id");
        return $stmt->execute(['id' => $id]);
    }

    /**
     * Déverrouille un compte et réinitialise les tentatives par ID
     */
    public function unlockAccount($id)
    {
        $stmt = $this->db->prepare("UPDATE users SET is_locked = FALSE, failed_attempts = 0 WHERE id = :id");
        return $stmt->execute(['id' => $id]);
    }

    /**
     * Met à jour le statut administrateur par ID
     */
    public function setAdminStatus($id, $isAdmin)
    {
        $stmt = $this->db->prepare("UPDATE users SET is_admin = :is_admin WHERE id = :id");
        return $stmt->execute([
            'is_admin' => filter_var($isAdmin, FILTER_VALIDATE_BOOLEAN) ? 'true' : 'false',
            'id' => $id
        ]);
    }

    /**
     * Réinitialise le mot de passe d'un utilisateur
     */
    public function resetPassword($id, $newPassword)
    {
        $hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);
        $stmt = $this->db->prepare("UPDATE users SET password = :password, failed_attempts = 0 WHERE id = :id");
        return $stmt->execute(['password' => $hashedPassword, 'id' => $id]);
    }

    /**
     * Vérifie le mot de passe d'un utilisateur
     */
    public function verifyPassword($email, $password)
    {
        $user = $this->findByEmail($email);
        if ($user) {
            return password_verify($password, $user['password']);

        }
        return false;
    }

    /**
     * Met à jour le mot de passe d'un utilisateur
     */
    public function updatePassword($id, $hashedPassword)
    {
        $stmt = $this->db->prepare("UPDATE users SET password = :password WHERE id = :id");
        return $stmt->execute(['password' => $hashedPassword, 'id' => $id]);
    }

    /**
     * Récupère l'historique des connexions pour un utilisateur spécifique
     */
    public function getLoginHistoryForUser($userId, $limit = 10)
    {
        $stmt = $this->db->prepare("
            SELECT * FROM login_history
            WHERE user_id = :user_id
            ORDER BY timestamp DESC 
            LIMIT :limit
        ");
        $stmt->bindValue(':user_id', $userId, PDO::PARAM_INT);
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Enregistre une nouvelle connexion
     */
    public function recordLogin($userId, $ipAddress, $device = null, $browser = null, $location = null)
    {
        $stmt = $this->db->prepare("
            INSERT INTO login_history (user_id, ip_address, device, browser, location) 
            VALUES (:user_id, :ip_address, :device, :browser, :location)
        ");
        return $stmt->execute([
            'user_id' => $userId,
            'ip_address' => $ipAddress,
            'device' => $device,
            'browser' => $browser,
            'location' => $location
        ]);
    }

    /**
     * Récupère les clés API d'un utilisateur
     */
    public function getApiKeysForUser($userId)
    {
        $stmt = $this->db->prepare("
            SELECT * FROM api_keys 
            WHERE user_id = :user_id
            ORDER BY created_at DESC
        ");
        $stmt->execute(['user_id' => $userId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Crée une nouvelle clé API pour un utilisateur
     */
    public function createApiKey($userId, $apiKey, $name = null, $permissions = '["read"]', $metadata = null)
    {
        try {
            $stmt = $this->db->prepare("
                INSERT INTO api_keys (user_id, api_key, name, permissions, metadata) 
                VALUES (:user_id, :api_key, :name, :permissions, :metadata)
            ");

            return $stmt->execute([
                'user_id' => $userId,
                'api_key' => $apiKey,
                'name' => $name,
                'permissions' => $permissions,
                'metadata' => $metadata
            ]);
        } catch (PDOException $e) {
            error_log("Error creating API key: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Change le statut d'une clé API
     */
    public function setApiKeyStatus($keyId, $isActive)
    {
        $stmt = $this->db->prepare("
            UPDATE api_keys 
            SET is_active = :is_active 
            WHERE id = :id
        ");
        return $stmt->execute([
            'is_active' => filter_var($isActive, FILTER_VALIDATE_BOOLEAN) ? 'true' : 'false',
            'id' => $keyId
        ]);
    }

    /**
     * Supprime une clé API
     */
    public function deleteApiKey($keyId)
    {
        $stmt = $this->db->prepare("DELETE FROM api_keys WHERE id = :id");
        return $stmt->execute(['id' => $keyId]);
    }

    /**
     * Récupère l'ID utilisateur associé à une clé API
     */
    public function getUserIdByApiKeyId($keyId)
    {
        $stmt = $this->db->prepare("SELECT user_id FROM api_keys WHERE id = :id");
        $stmt->execute(['id' => $keyId]);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result ? $result['user_id'] : null;
    }

    /**
     * Stocke un token de réinitialisation de mot de passe
     */
    public function storeResetToken($userId, $token, $expiresAt)
    {
        // Check if password_resets table exists
        try {
            $stmt = $this->db->prepare("
                CREATE TABLE IF NOT EXISTS password_resets (
                    id SERIAL PRIMARY KEY,
                    user_id INT NOT NULL,
                    token VARCHAR(255) NOT NULL,
                    expires_at TIMESTAMP NOT NULL,
                    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
                )
            ");
            $stmt->execute();

            $stmt = $this->db->prepare("INSERT INTO password_resets (user_id, token, expires_at) VALUES (?, ?, ?)");
            $stmt->execute([$userId, $token, $expiresAt]);
            return true;
        } catch (PDOException $e) {
            return false;
        }
    }

    /**
     * Trouve un token de réinitialisation
     */
    public function findResetToken($token)
    {
        $stmt = $this->db->prepare("SELECT * FROM password_resets WHERE token = ?");
        $stmt->execute([$token]);
        return $stmt->fetch();
    }

    /**
     * Supprime un token de réinitialisation
     */
    public function deleteResetToken($token)
    {
        $stmt = $this->db->prepare("DELETE FROM password_resets WHERE token = ?");
        $stmt->execute([$token]);
    }

    /**
     * Supprime un compte utilisateur
     */
    public function deleteAccount($userId)
    {
        $stmt = $this->db->prepare("DELETE FROM users WHERE id = :id");
        return $stmt->execute(['id' => $userId]);
    }

    /**
     * Récupère le mot de passe hashé d'un utilisateur par ID
     */
    public function getUserPasswordById($id)
    {
        $stmt = $this->db->prepare("SELECT password FROM users WHERE id = :id");
        $stmt->execute(['id' => $id]);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result ? $result['password'] : null;
    }
}