<?php
namespace Models;

use Core\Database;
use PDO;

class Ranking
{
    private $db;

    public function __construct()
    {
        $this->db = (new Database())->getConnection();
    }

    /**
     * Récupérer les utilisateurs principaux par ROI
     */
    public function getTopUsersByRoi($limit = 20)
    {
        $query = "
            SELECT r.*, u.username, u.avatar
            FROM user_roi_ranking r
            JOIN users u ON r.user_id = u.id
            WHERE r.roi IS NOT NULL
            ORDER BY r.roi DESC
            LIMIT :limit
        ";
        
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Récupérer les utilisateurs principaux par profit net
     */
    public function getTopUsersByProfit($limit = 20)
    {
        $query = "
            SELECT r.*, u.username, u.avatar
            FROM user_profit_ranking r
            JOIN users u ON r.user_id = u.id
            WHERE r.net_profit IS NOT NULL
            ORDER BY r.net_profit DESC
            LIMIT :limit
        ";
        
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Récupérer le classement ROI de l'utilisateur
     */
    public function getUserRoiRanking($userId)
    {
        $query = "
            SELECT r.*, 
                   (SELECT COUNT(*) FROM user_roi_ranking WHERE roi IS NOT NULL) as total_users,
                   ROUND((r.classement * 100.0 / (SELECT COUNT(*) FROM user_roi_ranking WHERE roi IS NOT NULL)), 1) as percentile
            FROM user_roi_ranking r
            WHERE r.user_id = :user_id
            LIMIT 1
        ";
        
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':user_id', $userId, PDO::PARAM_INT);
        $stmt->execute();
        
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    /**
     * Récupérer le classement profit de l'utilisateur
     */
    public function getUserProfitRanking($userId)
    {
        $query = "
            SELECT r.*, 
                   (SELECT COUNT(*) FROM user_profit_ranking WHERE net_profit IS NOT NULL) as total_users,
                   ROUND((r.classement * 100.0 / (SELECT COUNT(*) FROM user_profit_ranking WHERE net_profit IS NOT NULL)), 1) as percentile
            FROM user_profit_ranking r
            WHERE r.user_id = :user_id
            LIMIT 1
        ";
        
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':user_id', $userId, PDO::PARAM_INT);
        $stmt->execute();
        
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    /**
     * Récupérer la répartition des utilisateurs par ROI
     */
    public function getRoiDistribution()
    {
        $query = "
            WITH distribution_data AS (
                SELECT 
                    CASE 
                        WHEN roi < 0 THEN 'Negative'
                        WHEN roi BETWEEN 0 AND 10 THEN '0-10%'
                        WHEN roi BETWEEN 10 AND 25 THEN '10-25%'
                        WHEN roi BETWEEN 25 AND 50 THEN '25-50%'
                        WHEN roi BETWEEN 50 AND 100 THEN '50-100%'
                        WHEN roi > 100 THEN '100%+'
                    END as range_category,
                    COUNT(*) as count
                FROM user_roi_ranking
                WHERE roi IS NOT NULL
                GROUP BY range_category
            )
            SELECT 
                range_category as range, 
                count
            FROM distribution_data
            ORDER BY 
                CASE 
                    WHEN range_category = 'Negative' THEN 1
                    WHEN range_category = '0-10%' THEN 2
                    WHEN range_category = '10-25%' THEN 3
                    WHEN range_category = '25-50%' THEN 4
                    WHEN range_category = '50-100%' THEN 5
                    WHEN range_category = '100%+' THEN 6
            END
        ";
        
        $stmt = $this->db->prepare($query);
        $stmt->execute();
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Récupérer la répartition des utilisateurs par profit net
     */
    public function getProfitDistribution()
    {
        $query = "
            WITH distribution_data AS (
                SELECT 
                    CASE 
                        WHEN net_profit < 0 THEN 'Negative'
                        WHEN net_profit BETWEEN 0 AND 1000 THEN '0-1K'
                        WHEN net_profit BETWEEN 1000 AND 5000 THEN '1K-5K'
                        WHEN net_profit BETWEEN 5000 AND 10000 THEN '5K-10K'
                        WHEN net_profit BETWEEN 10000 AND 50000 THEN '10K-50K'
                        WHEN net_profit > 50000 THEN '50K+'
                    END as range_category,
                    COUNT(*) as count
                FROM user_profit_ranking
                WHERE net_profit IS NOT NULL
                GROUP BY range_category
            )
            SELECT 
                range_category as range, 
                count
            FROM distribution_data
            ORDER BY 
                CASE 
                    WHEN range_category = 'Negative' THEN 1
                    WHEN range_category = '0-1K' THEN 2
                    WHEN range_category = '1K-5K' THEN 3
                    WHEN range_category = '5K-10K' THEN 4
                    WHEN range_category = '10K-50K' THEN 5
                    WHEN range_category = '50K+' THEN 6
            END
        ";
        
        $stmt = $this->db->prepare($query);
        $stmt->execute();
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Récupérer les statistiques et totaux
     */
    public function getRankingStats()
    {
        $stats = [];
        
        // Nombre total d'utilisateurs classés
        $query = "SELECT COUNT(*) as count FROM user_roi_ranking WHERE roi IS NOT NULL";
        $stmt = $this->db->prepare($query);
        $stmt->execute();
        $stats['total_users'] = $stmt->fetch(PDO::FETCH_ASSOC)['count'];
        
        // ROI moyen
        $query = "SELECT AVG(roi) as avg_roi FROM user_roi_ranking WHERE roi IS NOT NULL";
        $stmt = $this->db->prepare($query);
        $stmt->execute();
        $stats['avg_roi'] = $stmt->fetch(PDO::FETCH_ASSOC)['avg_roi'];
        
        // Profit moyen
        $query = "SELECT AVG(net_profit) as avg_profit FROM user_profit_ranking WHERE net_profit IS NOT NULL";
        $stmt = $this->db->prepare($query);
        $stmt->execute();
        $stats['avg_profit'] = $stmt->fetch(PDO::FETCH_ASSOC)['avg_profit'];
        
        // ROI maximum
        $query = "SELECT MAX(roi) as max_roi FROM user_roi_ranking WHERE roi IS NOT NULL";
        $stmt = $this->db->prepare($query);
        $stmt->execute();
        $stats['max_roi'] = $stmt->fetch(PDO::FETCH_ASSOC)['max_roi'];
        
        // Profit maximum
        $query = "SELECT MAX(net_profit) as max_profit FROM user_profit_ranking WHERE net_profit IS NOT NULL";
        $stmt = $this->db->prepare($query);
        $stmt->execute();
        $stats['max_profit'] = $stmt->fetch(PDO::FETCH_ASSOC)['max_profit'];
        
        return $stats;
    }
}