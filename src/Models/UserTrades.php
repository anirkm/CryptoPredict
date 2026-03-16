<?php
namespace Models;

use Core\Database;
use PDO;

class UserTrades
{
    private $db;

    public function __construct()
    {
        $this->db = (new Database())->getConnection();
    }

    public function getTradesByUserId($userId)
    {
        $stmt = $this->db->prepare("
            SELECT t.*, c.mapped_instrument, c.base_quote, c.image_url 
            FROM trades t 
            JOIN crypto c ON t.crypto_id = c.id 
            WHERE t.user_id = :user_id 
            ORDER BY t.created_at DESC
        ");
        $stmt->execute(['user_id' => $userId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getPortfolioValue($userId)
    {
        // Obtenir le total des achats par crypto
        $buyTrades = $this->db->prepare("
            SELECT t.crypto_id, SUM(t.amount) as total_bought
            FROM trades t
            WHERE t.user_id = :user_id AND t.type = 'buy'
            GROUP BY t.crypto_id
        ");
        $buyTrades->execute(['user_id' => $userId]);
        $buys = $buyTrades->fetchAll(PDO::FETCH_ASSOC);

        // Obtenir le total des ventes par crypto
        $sellTrades = $this->db->prepare("
            SELECT t.crypto_id, SUM(t.amount) as total_sold
            FROM trades t
            WHERE t.user_id = :user_id AND t.type = 'sell'
            GROUP BY t.crypto_id
        ");
        $sellTrades->execute(['user_id' => $userId]);
        $sells = $sellTrades->fetchAll(PDO::FETCH_KEY_PAIR);

        $portfolioValue = 0;
        foreach ($buys as $buy) {
            $cryptoId = $buy['crypto_id'];
            $totalBought = $buy['total_bought'];
            $totalSold = $sells[$cryptoId] ?? 0;
            $currentHolding = $totalBought - $totalSold;

            if ($currentHolding > 0) {
                // Obtenir le dernier prix pour cette crypto
                $latestPrice = $this->db->prepare("
                    SELECT close
                    FROM crypto_prices
                    WHERE crypto_id = :crypto_id
                    ORDER BY timestamp DESC
                    LIMIT 1
                ");
                $latestPrice->execute(['crypto_id' => $cryptoId]);
                $price = $latestPrice->fetchColumn();
                $portfolioValue += $currentHolding * $price;
            }
        }
        return $portfolioValue;
    }

    // Nouvelle méthode pour les trades paginés
    public function getPaginatedTradesByUserId($userId, $page = 1, $limit = 10, $type = null)
    {
        $offset = ($page - 1) * $limit;

        $typeCondition = "";
        $params = ['user_id' => $userId];

        if ($type && in_array($type, ['buy', 'sell'])) {
            $typeCondition = "AND t.type = :type";
            $params['type'] = $type;
        }

        $query = "
            SELECT t.*, c.mapped_instrument, c.base_quote, c.image_url 
            FROM trades t 
            JOIN crypto c ON t.crypto_id = c.id 
            WHERE t.user_id = :user_id 
            $typeCondition
            ORDER BY t.created_at DESC
            LIMIT :limit OFFSET :offset
        ";

        $stmt = $this->db->prepare($query);

        foreach ($params as $key => $value) {
            $stmt->bindValue(":$key", $value);
        }

        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Obtenir le nombre total pour la pagination
    public function getTradesCountByUserId($userId, $type = null)
    {
        $typeCondition = "";
        $params = ['user_id' => $userId];

        if ($type && in_array($type, ['buy', 'sell'])) {
            $typeCondition = "AND type = :type";
            $params['type'] = $type;
        }

        $query = "SELECT COUNT(*) FROM trades WHERE user_id = :user_id $typeCondition";
        $stmt = $this->db->prepare($query);

        foreach ($params as $key => $value) {
            $stmt->bindValue(":$key", $value);
        }

        $stmt->execute();
        return $stmt->fetchColumn();
    }

    public function addTrade($userId, $type, $amount, $price, $cryptoId)
    {
        $stmt = $this->db->prepare("
            INSERT INTO trades (user_id, type, amount, price, crypto_id) 
            VALUES (:user_id, :type, :amount, :price, :crypto_id)
        ");
        return $stmt->execute([
            'user_id' => $userId,
            'type' => $type,
            'amount' => $amount,
            'price' => $price,
            'crypto_id' => $cryptoId
        ]);
    }

    public function updateTrade($tradeId, $type, $amount, $price, $cryptoId)
    {
        $stmt = $this->db->prepare("
            UPDATE trades 
            SET type = :type, amount = :amount, price = :price, crypto_id = :crypto_id 
            WHERE id = :id
        ");
        return $stmt->execute([
            'type' => $type,
            'amount' => $amount,
            'price' => $price,
            'crypto_id' => $cryptoId,
            'id' => $tradeId
        ]);
    }

    public function deleteTrade($tradeId)
    {
        $stmt = $this->db->prepare("DELETE FROM trades WHERE id = :id");
        return $stmt->execute(['id' => $tradeId]);
    }

    public function getTradeById($tradeId)
    {
        $stmt = $this->db->prepare("
            SELECT t.*, c.mapped_instrument, c.base_quote, c.image_url 
            FROM trades t 
            JOIN crypto c ON t.crypto_id = c.id 
            WHERE t.id = :id
        ");
        $stmt->execute(['id' => $tradeId]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function countTradesByUser($userId)
    {
        $stmt = $this->db->prepare("SELECT COUNT(*) FROM trades WHERE user_id = :user_id");
        $stmt->execute(['user_id' => $userId]);
        return $stmt->fetchColumn();
    }

    public function calculateNetProfitForUser($userId)
    {
        $stmt = $this->db->prepare("
            SELECT 
                SUM(CASE WHEN type = 'sell' THEN amount * price ELSE 0 END) -
                SUM(CASE WHEN type = 'buy' THEN amount * price ELSE 0 END) AS net_profit
            FROM trades
            WHERE user_id = :user_id
        ");
        $stmt->execute(['user_id' => $userId]);
        $result = $stmt->fetchColumn();
        if ($result !== false && $result !== null) {
            $result = str_replace(',', '.', $result);
            return (float) $result;
        }
        return 0.0;
    }

    public function getLastTradeForUser($userId)
    {
        $stmt = $this->db->prepare("
            SELECT t.*, c.mapped_instrument, c.base_quote, c.image_url 
            FROM trades t 
            JOIN crypto c ON t.crypto_id = c.id 
            WHERE t.user_id = :user_id 
            ORDER BY t.created_at DESC 
            LIMIT 1
        ");
        $stmt->execute(['user_id' => $userId]);
        return $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
    }

    public function countSuccessfulTradesByUser($userId)
    {
        $stmt = $this->db->prepare("
            SELECT COUNT(*) 
            FROM trades 
            WHERE user_id = :user_id AND type = 'sell'
        ");
        $stmt->execute(['user_id' => $userId]);
        return $stmt->fetchColumn();
    }

    public function getRecentTradesForUser($userId, $limit = 5)
    {
        $stmt = $this->db->prepare("
            SELECT t.*, c.mapped_instrument, c.base_quote, c.image_url 
            FROM trades t 
            JOIN crypto c ON t.crypto_id = c.id 
            WHERE t.user_id = :user_id 
            ORDER BY t.created_at DESC 
            LIMIT :limit
        ");
        $stmt->bindValue(':user_id', $userId, PDO::PARAM_INT);
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getFavoriteCryptosForUser($userId, $limit = 3)
    {
        $stmt = $this->db->prepare("
            SELECT c.*, COUNT(t.id) as trade_count
            FROM trades t
            JOIN crypto c ON t.crypto_id = c.id
            WHERE t.user_id = :user_id
            GROUP BY c.id
            ORDER BY trade_count DESC
            LIMIT :limit
        ");
        $stmt->bindValue(':user_id', $userId, PDO::PARAM_INT);
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}