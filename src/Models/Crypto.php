<?php
namespace Models;

use Core\Database;
use PDO;

class Crypto
{
    private $db;

    public function __construct()
    {
        $this->db = (new Database())->getConnection();
    }

    public function getAllCryptos()
    {
        $stmt = $this->db->prepare("SELECT * FROM crypto ORDER BY mapped_instrument ASC");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getCryptoById($id)
    {
        $stmt = $this->db->prepare("SELECT * FROM crypto WHERE id = :id");
        $stmt->execute(['id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function getCryptosWithLatestPrices($limit = 100, $offset = 0, $sortBy = 'market_cap', $sortOrder = 'DESC')
    {
        // Colonnes de tri valides
        $validSortColumns = ['mapped_instrument', 'price', 'price_change_24h', 'market_cap', 'volume_24h'];
        $sortBy = in_array($sortBy, $validSortColumns) ? $sortBy : 'market_cap';
        $sortOrder = strtoupper($sortOrder) === 'ASC' ? 'ASC' : 'DESC';

        $query = "
            SELECT 
                c.*,
                cp_latest.close AS price,
                (cp_latest.close - cp_24h_ago.close) AS price_change_24h,
                ((cp_latest.close - cp_24h_ago.close) / cp_24h_ago.close * 100) AS price_change_percentage_24h,
                c.market_cap AS market_cap,                
                (cp_latest.volume * cp_latest.close) AS volume_24h,
                (
                    SELECT JSON_AGG(sparkline_data.close)
                    FROM (
                        SELECT close
                        FROM crypto_prices
                        WHERE crypto_id = c.id
                        AND timestamp >= NOW() - INTERVAL '30 DAYS'
                        ORDER BY timestamp
                        LIMIT 30
                    ) AS sparkline_data
                ) AS sparkline_data
            FROM 
                crypto c
            LEFT JOIN (
                SELECT 
                    crypto_id,
                    close,
                    volume,
                    timestamp
                FROM 
                    crypto_prices
                WHERE 
                    (crypto_id, timestamp) IN (
                        SELECT 
                            crypto_id, 
                            MAX(timestamp) as max_time
                        FROM 
                            crypto_prices
                        GROUP BY 
                            crypto_id
                    )
            ) cp_latest ON c.id = cp_latest.crypto_id
            LEFT JOIN (
                SELECT 
                    cp_yesterday.crypto_id,
                    cp_yesterday.close
                FROM 
                    crypto_prices cp_yesterday
                JOIN (
                    SELECT 
                        crypto_id, 
                        MAX(timestamp) - INTERVAL '1 DAY' as timestamp_24h_ago
                    FROM 
                        crypto_prices
                    GROUP BY 
                        crypto_id
                ) cp_yesterday_time ON cp_yesterday.crypto_id = cp_yesterday_time.crypto_id 
                AND cp_yesterday.timestamp = cp_yesterday_time.timestamp_24h_ago
            ) cp_24h_ago ON c.id = cp_24h_ago.crypto_id
            ORDER BY 
                $sortBy $sortOrder
            LIMIT :limit OFFSET :offset
        ";

        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':limit', $limit, PDO::PARAM_INT);
        $stmt->bindParam(':offset', $offset, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getTotalMarketCap(): float|int
    {
        $stmt = $this->db->prepare("SELECT SUM(market_cap) AS total_market_cap FROM crypto");
        $stmt->execute();
        $result = $stmt->fetch(PDO::FETCH_ASSOC);

        // Convertir le total en milliards
        return isset($result['total_market_cap']) ? $result['total_market_cap'] / 1e9 : 0;
    }

    public function getMarketCapHistory($days = 7): array
    {
        $query = "
            SELECT 
                date_trunc('day', cp.timestamp) AS date,
                SUM(cp.close * cp.volume) AS market_cap
            FROM 
                crypto_prices cp
            WHERE 
                cp.timestamp >= (
                    SELECT MAX(timestamp) FROM crypto_prices
                ) - ((:days) || ' DAYS')::INTERVAL
            GROUP BY 
                date_trunc('day', cp.timestamp)
            ORDER BY 
                date_trunc('day', cp.timestamp)
        ";

        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':days', $days, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getTotalCryptos()
    {
        $stmt = $this->db->prepare("SELECT COUNT(*) AS count FROM crypto");
        $stmt->execute();
        $result = $stmt->fetch(PDO::FETCH_ASSOC);

        return $result['count'] ?? 0;
    }

    public function getCryptoBySymbol($symbol)
    {
        $stmt = $this->db->prepare("
            SELECT 
                c.*,
                cp.close AS current_price,
                cp.volume AS current_volume,
                (cp.close - cp_prev.close) AS price_change_24h,
                ((cp.close - cp_prev.close) / cp_prev.close * 100) AS price_change_percentage_24h
            FROM 
                crypto c
            LEFT JOIN (
                SELECT 
                    crypto_id,
                    close,
                    volume,
                    timestamp
                FROM 
                    crypto_prices
                WHERE 
                    (crypto_id, timestamp) IN (
                        SELECT 
                            crypto_id, 
                            MAX(timestamp) as max_time
                        FROM 
                            crypto_prices
                        GROUP BY 
                            crypto_id
                    )
            ) cp ON c.id = cp.crypto_id
            LEFT JOIN (
                SELECT 
                    cp_yesterday.crypto_id,
                    cp_yesterday.close
                FROM 
                    crypto_prices cp_yesterday
                JOIN (
                    SELECT 
                        crypto_id, 
                        MAX(timestamp) - INTERVAL '1 DAY' as timestamp_24h_ago
                    FROM 
                        crypto_prices
                    GROUP BY 
                        crypto_id
                ) cp_yesterday_time ON cp_yesterday.crypto_id = cp_yesterday_time.crypto_id 
                AND cp_yesterday.timestamp = cp_yesterday_time.timestamp_24h_ago
            ) cp_prev ON c.id = cp_prev.crypto_id
            WHERE c.mapped_instrument = :symbol
        ");

        $stmt->execute(['symbol' => $symbol]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function getCryptoPriceHistory($cryptoId, $days = 30)
    {
        $stmt = $this->db->prepare("
            SELECT 
                timestamp,
                open,
                high,
                low,
                close,
                volume
            FROM 
                crypto_prices
            WHERE 
                crypto_id = :crypto_id
                AND timestamp >= (
                    SELECT MAX(timestamp) FROM crypto_prices WHERE crypto_id = :crypto_id
                ) - ((:days) || ' DAYS')::INTERVAL
            ORDER BY 
                timestamp
        ");

        $stmt->bindParam(':crypto_id', $cryptoId, PDO::PARAM_INT);
        $stmt->bindParam(':days', $days, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getCryptoMarketStats($cryptoId)
    {
        $stmt = $this->db->prepare("
            WITH daily_stats AS (
                SELECT
                    date_trunc('day', timestamp) as day,
                    MAX(high) as day_high,
                    MIN(low) as day_low,
                    SUM(volume) as day_volume,
                    AVG(close) as day_avg
                FROM
                    crypto_prices
                WHERE
                    crypto_id = :crypto_id
                    AND timestamp >= NOW() - INTERVAL '30 DAYS'
                GROUP BY
                    date_trunc('day', timestamp)
            )
            SELECT
                MAX(day_high) as month_high,
                MIN(day_low) as month_low,
                AVG(day_avg) as month_avg,
                AVG(day_volume) as avg_volume
            FROM
                daily_stats
        ");

        $stmt->execute(['crypto_id' => $cryptoId]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function getRelatedCryptos($cryptoId, $limit = 3)
    {
        $stmt = $this->db->prepare("
            SELECT 
                c.*,
                cp.close AS price,
                ((cp.close - cp_prev.close) / cp_prev.close * 100) AS price_change_percentage_24h
            FROM 
                crypto c
            LEFT JOIN (
                SELECT 
                    crypto_id,
                    close,
                    timestamp
                FROM 
                    crypto_prices
                WHERE 
                    (crypto_id, timestamp) IN (
                        SELECT 
                            crypto_id, 
                            MAX(timestamp) as max_time
                        FROM 
                            crypto_prices
                        GROUP BY 
                            crypto_id
                    )
            ) cp ON c.id = cp.crypto_id
            LEFT JOIN (
                SELECT 
                    cp_yesterday.crypto_id,
                    cp_yesterday.close
                FROM 
                    crypto_prices cp_yesterday
                JOIN (
                    SELECT 
                        crypto_id, 
                        MAX(timestamp) - INTERVAL '1 DAY' as timestamp_24h_ago
                    FROM 
                        crypto_prices
                    GROUP BY 
                        crypto_id
                ) cp_yesterday_time ON cp_yesterday.crypto_id = cp_yesterday_time.crypto_id 
                AND cp_yesterday.timestamp = cp_yesterday_time.timestamp_24h_ago
            ) cp_prev ON c.id = cp_prev.crypto_id
            WHERE c.id != :crypto_id
            ORDER BY c.market_cap DESC
            LIMIT :limit
        ");

        $stmt->bindParam(':crypto_id', $cryptoId, PDO::PARAM_INT);
        $stmt->bindParam(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
