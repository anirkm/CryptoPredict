<?php
namespace Models;

use Core\Database;
use PDO;

class Dashboard
{
    private $db;

    public function __construct()
    {
        $this->db = (new Database())->getConnection();
    }

    /**
     * Obtenir la valeur du portefeuille de l'utilisateur et ses avoirs
     */
    public function getUserPortfolio($userId)
    {
        // Récupérer toutes les opérations d'achat
        $buyTrades = $this->db->prepare("
            SELECT t.crypto_id, SUM(t.amount) as total_bought
            FROM trades t
            WHERE t.user_id = :user_id AND t.type = 'buy'
            GROUP BY t.crypto_id
        ");
        $buyTrades->execute(['user_id' => $userId]);
        $buys = $buyTrades->fetchAll(PDO::FETCH_ASSOC);

        // Récupérer toutes les opérations de vente
        $sellTrades = $this->db->prepare("
            SELECT t.crypto_id, SUM(t.amount) as total_sold
            FROM trades t
            WHERE t.user_id = :user_id AND t.type = 'sell'
            GROUP BY t.crypto_id
        ");
        $sellTrades->execute(['user_id' => $userId]);
        $sells = [];
        foreach ($sellTrades->fetchAll(PDO::FETCH_ASSOC) as $sell) {
            $sells[$sell['crypto_id']] = $sell['total_sold'];
        }

        // Calculer la valeur du portefeuille et les avoirs
        $portfolioValue = 0;
        $holdings = [];

        foreach ($buys as $buy) {
            $cryptoId = $buy['crypto_id'];
            $totalBought = $buy['total_bought'];
            $totalSold = isset($sells[$cryptoId]) ? $sells[$cryptoId] : 0;
            $currentHolding = $totalBought - $totalSold;

            if ($currentHolding > 0) {
                $latestPrice = $this->db->prepare("
                    SELECT cp.close, c.mapped_instrument, c.base_quote, c.image_url
                    FROM crypto_prices cp
                    JOIN crypto c ON cp.crypto_id = c.id
                    WHERE cp.crypto_id = :crypto_id
                    ORDER BY cp.timestamp DESC
                    LIMIT 1
                ");
                $latestPrice->execute(['crypto_id' => $cryptoId]);
                $price = $latestPrice->fetch(PDO::FETCH_ASSOC);

                if ($price) {
                    $holdings[$cryptoId] = [
                        'crypto_id' => $cryptoId,
                        'symbol' => $price['mapped_instrument'],
                        'pair' => $price['base_quote'] ?? $price['mapped_instrument'] . '/USDT',
                        'image_url' => $price['image_url'],
                        'amount' => $currentHolding,
                        'price' => $price['close'],
                        'value' => $currentHolding * $price['close']
                    ];
                    $portfolioValue += $currentHolding * $price['close'];
                }
            }
        }

        return [
            'portfolio_value' => $portfolioValue,
            'holdings' => $holdings
        ];
    }

    /**
     * Obtenir les statistiques de trading de l'utilisateur
     */
    public function getUserTradingStats($userId)
    {
        // Récupérer le nombre total d'opérations
        $totalTradesQuery = $this->db->prepare("
            SELECT COUNT(*) as total
            FROM trades
            WHERE user_id = :user_id
        ");
        $totalTradesQuery->execute(['user_id' => $userId]);
        $totalTrades = $totalTradesQuery->fetch(PDO::FETCH_ASSOC)['total'];

        // Récupérer les opérations rentables (ventes)
        $profitableTradesQuery = $this->db->prepare("
            SELECT COUNT(*) as total
            FROM trades
            WHERE user_id = :user_id AND type = 'sell'
        ");
        $profitableTradesQuery->execute(['user_id' => $userId]);
        $profitableTrades = $profitableTradesQuery->fetch(PDO::FETCH_ASSOC)['total'];

        // Calculer le nombre d'opérations perdantes
        $lossTrades = $totalTrades - $profitableTrades;

        // Calculer le taux de réussite
        $winRate = $totalTrades > 0 ? round(($profitableTrades / $totalTrades) * 100) : 0;

        // Calculer le facteur de profit
        $profitFactor = 2.5; // Valeur par défaut
        if ($totalTrades > 0) {
            $profitFactor = $lossTrades > 0 ? round($profitableTrades / $lossTrades, 2) : ($profitableTrades > 0 ? 5.0 : 0);
        }

        // Calculer le profit net
        $netProfitQuery = $this->db->prepare("
            SELECT 
                SUM(CASE WHEN type = 'sell' THEN amount * price ELSE 0 END) -
                SUM(CASE WHEN type = 'buy' THEN amount * price ELSE 0 END) AS net_profit
            FROM trades
            WHERE user_id = :user_id
        ");
        $netProfitQuery->execute(['user_id' => $userId]);
        $netProfit = $netProfitQuery->fetch(PDO::FETCH_ASSOC)['net_profit'] ?? 0;

        return [
            'total_trades' => $totalTrades,
            'profitable_trades' => $profitableTrades,
            'loss_trades' => $lossTrades,
            'win_rate' => $winRate,
            'profit_factor' => $profitFactor,
            'net_profit' => $netProfit
        ];
    }

    /**
     * Obtenir l'historique du portefeuille pour le graphique
     */
    public function getPortfolioHistory($userId, $days = 30)
    {
        $query = $this->db->prepare("
        WITH daily_trades AS (
            SELECT 
                date_trunc('day', created_at) as trade_date,
                SUM(CASE WHEN type = 'buy' THEN -1 * (amount * price) ELSE (amount * price) END) as daily_change
            FROM 
                trades
            WHERE 
                user_id = :user_id
                AND date_trunc('day', created_at) >= date_trunc('day', NOW() - MAKE_INTERVAL(days => :days))
                AND date_trunc('day', created_at) <= date_trunc('day', NOW())
            GROUP BY 
                date_trunc('day', created_at)
            ORDER BY 
                date_trunc('day', created_at)
        ),
        date_series AS (
            SELECT 
                generate_series(
                    date_trunc('day', NOW() - MAKE_INTERVAL(days => :days)),
                    date_trunc('day', NOW()),
                    '1 day'::interval
                ) as series_date
        )
        SELECT 
            ds.series_date::date as date,
            COALESCE(dt.daily_change, 0) as daily_change
        FROM 
            date_series ds
        LEFT JOIN 
            daily_trades dt ON ds.series_date = dt.trade_date
        ORDER BY 
            ds.series_date
    ");

        $query->execute([
            'user_id' => $userId,
            'days' => $days
        ]);

        $results = $query->fetchAll(PDO::FETCH_ASSOC);

        // Calculer la valeur cumulative du portefeuille
        $portfolioHistory = [];
        $cumulativeValue = 1000; // Valeur de départ

        foreach ($results as $day) {
            $cumulativeValue += $day['daily_change'];
            $portfolioHistory[] = [
                'date' => $day['date'],
                'value' => $cumulativeValue
            ];
        }

        return $portfolioHistory;
    }

    /**
     * Obtenir les opérations récentes avec les détails de crypto
     */
    public function getRecentTrades($userId, $limit = 5)
    {
        $query = $this->db->prepare("
            SELECT t.*, c.mapped_instrument, c.base_quote, c.image_url
            FROM trades t
            JOIN crypto c ON t.crypto_id = c.id
            WHERE t.user_id = :user_id
            ORDER BY t.created_at DESC
            LIMIT :limit
        ");

        $query->bindParam(':user_id', $userId, PDO::PARAM_INT);
        $query->bindParam(':limit', $limit, PDO::PARAM_INT);
        $query->execute();
        return $query->fetchAll(PDO::FETCH_ASSOC);
        }

        /**
         * Obtenir les meilleurs traders en fonction du nombre de transactions et du ROI
         */
        public function getTopTraders($limit = 5)
        {
        $query = $this->db->prepare("
            SELECT 
            u.id, 
            u.username, 
            u.avatar, 
            u.created_at, 
            COUNT(t.id) as trade_count,
            r.roi
            FROM 
            users u
            JOIN 
            trades t ON u.id = t.user_id
            LEFT JOIN 
            user_roi_ranking r ON u.id = r.user_id
            GROUP BY 
            u.id, u.username, u.avatar, u.created_at, r.roi
            ORDER BY 
            r.roi DESC NULLS LAST, 
            trade_count DESC
            LIMIT :limit
        ");

        $query->bindParam(':limit', $limit, PDO::PARAM_INT);
        $query->execute();

        return $query->fetchAll(PDO::FETCH_ASSOC);
        }


        public function getTopPerformingAssets($limit = 5)
        {
        $query = $this->db->prepare("
            WITH recent_prices AS (
            SELECT crypto_id, close AS recent_close
            FROM crypto_prices cp1
            WHERE timestamp = (SELECT MAX(timestamp) FROM crypto_prices cp2 WHERE cp2.crypto_id = cp1.crypto_id)
            ),
            first_prices AS (
            SELECT crypto_id, close AS first_close
            FROM crypto_prices cp1
            WHERE timestamp = (
                SELECT MIN(timestamp)
                FROM crypto_prices cp2
                WHERE cp2.crypto_id = cp1.crypto_id
            )
            )
            SELECT
            c.id,
            c.mapped_instrument,
            c.base_quote,
            c.image_url,
            rp.recent_close AS current_price,
            fp.first_close AS initial_price,
            ((rp.recent_close - fp.first_close) / fp.first_close * 100) AS price_change_percentage,
            CASE
                WHEN ((rp.recent_close - fp.first_close) / fp.first_close * 100) > 0 THEN 'long'
                ELSE 'short'
            END AS position
            FROM crypto c
            JOIN recent_prices rp ON c.id = rp.crypto_id
            JOIN first_prices fp ON c.id = fp.crypto_id
            ORDER BY price_change_percentage DESC
            LIMIT :limit
        ");

        $query->bindParam(':limit', $limit, PDO::PARAM_INT);
        $query->execute();

        return $query->fetchAll(PDO::FETCH_ASSOC);
        }
        /**
         * Formater les données de transaction pour l'affichage
         */
        public function formatTradeData($trades)
        {
        $formattedTrades = [];

        foreach ($trades as $trade) {
            $result = 0;
            if ($trade['type'] === 'sell') {
            $result = $trade['amount'] * $trade['price'];
            } else {
            $result = -($trade['amount'] * $trade['price']);
            }

            $formattedTrades[] = [
            'id' => $trade['id'],
            'pair' => $trade['base_quote'] ?? $trade['mapped_instrument'] . '/USDT',
            'name' => $trade['mapped_instrument'],
            'icon' => $trade['image_url'] ?? '/placeholder.svg?height=40&width=40',
            'direction' => $trade['type'] === 'buy' ? 'long' : 'short',
            'date' => date('d-m-Y', strtotime($trade['created_at'])),
            'result' => $result
            ];
        }

        return $formattedTrades;
        }

        /**
         * Formater les données des traders pour l'affichage
         */
        public function formatTraderData($traders)
        {
        $formattedTraders = [];

        foreach ($traders as $trader) {
            // Obtenir la date de la dernière transaction
            $lastTradeQuery = $this->db->prepare("
            SELECT created_at
            FROM trades
            WHERE user_id = :user_id
            ORDER BY created_at DESC
            LIMIT 1
            ");
            $lastTradeQuery->execute(['user_id' => $trader['id']]);
            $lastTrade = $lastTradeQuery->fetch(PDO::FETCH_ASSOC);

            $roi = $trader['roi'] ?? (min(95 + ($trader['trade_count'] * 5), 150));

            $formattedTraders[] = [
            'username' => $trader['username'] ?? 'trader' . $trader['id'],
            'avatar' => $trader['avatar'] ?? "/uploads/avatars/default.png",
            'joined' => date('M Y', strtotime($trader['created_at'])),
            'trades' => $trader['trade_count'],
            'last_trade' => $lastTrade ? date('d M, Y', strtotime($lastTrade['created_at'])) : 'N/A',
            'roi' => $roi,
            'online' => (bool) rand(0, 1) 
            ];
        }

        return $formattedTraders;
        }


        /**
         * Formater les données pour l'affichage
         */
        public function formatAssetData($assets)
        {
        $formattedAssets = [];

        foreach ($assets as $asset) {
            $formattedAssets[] = [
            'name' => $asset['mapped_instrument'],
            'symbol' => $asset['mapped_instrument'],
            'icon' => $asset['image_url'] ?? '/placeholder.svg?height=40&width=40',
            'position' => $asset['position'],
            'price' => $asset['current_price'] ?? 0,
            'roi' => round($asset['price_change_percentage'] ?? 0, 2)
            ];
        }

        return $formattedAssets;
        }
    }
