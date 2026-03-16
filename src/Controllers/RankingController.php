<?php
namespace Controllers;

use Models\Ranking;
use Models\User;

class RankingController extends BaseController
{
    private $rankingModel;
    private $userModel;

    public function __construct()
    {
        parent::__construct();
        $this->rankingModel = new Ranking();
        $this->userModel = new User();
    }

    public function listRankings()
    {
        // Récupère l'ID de l'utilisateur actuel
        $userId = $_SESSION['user_id'] ?? null;
        if (!$userId) {
            header('Location: /login');
            exit;
        }

        // Type de vue par défaut (roi ou profit)
        $viewType = isset($_GET['view']) && $_GET['view'] === 'profit' ? 'profit' : 'roi';
        
        // Récupère les données des classements
        $topUsers = $viewType === 'roi' 
            ? $this->rankingModel->getTopUsersByRoi(50)
            : $this->rankingModel->getTopUsersByProfit(50);
            
        $userRoiRanking = $this->rankingModel->getUserRoiRanking($userId);
        $userProfitRanking = $this->rankingModel->getUserProfitRanking($userId);
        
        $distribution = $viewType === 'roi'
            ? $this->rankingModel->getRoiDistribution()
            : $this->rankingModel->getProfitDistribution();
            
        $stats = $this->rankingModel->getRankingStats();
        
        // Récupère les données de l'utilisateur actuel
        $user = $this->userModel->findById($userId);
        
        // Vérifie si l'utilisateur a des données de classement
        $hasRankingData = !empty($userRoiRanking) || !empty($userProfitRanking);
        
        // Si l'utilisateur n'a aucune activité de trading, fournit un message utile
        if (!$hasRankingData) {
            $_SESSION['info'] = "Vous n'avez pas encore de données de classement. Commencez à trader pour apparaître dans les classements !";
        }
        
        // Formate les données de distribution pour les graphiques
        $categories = [];
        $counts = [];
        foreach ($distribution as $item) {
            $categories[] = $item['range'];
            $counts[] = (int)$item['count'];
        }

        // Prépare les données pour la vue
        $data = [
            'viewType' => $viewType,
            'topUsers' => $topUsers,
            'userRoiRanking' => $userRoiRanking,
            'userProfitRanking' => $userProfitRanking,
            'user' => $user,
            'hasRankingData' => $hasRankingData,
            'distribution' => [
                'categories' => json_encode($categories),
                'counts' => json_encode($counts)
            ],
            'stats' => $stats
        ];
        
        $this->render('user/rankings', $data);
    }
}