<?php
namespace Controllers;

use Models\Crypto;

require_once __DIR__ . '/../Utils/PredictionCrypto.php';

class CryptoController extends BaseController
{
    private $cryptoModel;

    public function __construct()
    {
        parent::__construct();
        $this->cryptoModel = new Crypto();
    }
    
    public function listCrypto()
    {
        // Récupère les paramètres de la page
        $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
        $limit = isset($_GET['limit']) ? (int)$_GET['limit'] : 24;
        $sortBy = isset($_GET['sort']) ? $_GET['sort'] : 'market_cap';
        $sortOrder = isset($_GET['order']) ? $_GET['order'] : 'DESC';
        $days = isset($_GET['days']) ? (int)$_GET['days'] : 7;
        
        // Valide et nettoie les entrées utilisateur
        $page = max(1, $page);
        $limit = max(1, min(100, $limit));
        $days = in_array($days, [1, 7, 30, 365]) ? $days : 7; // Périodes valides
        $offset = ($page - 1) * $limit;
        
        // Récupère les données des cryptos avec les prix les plus récents
        $cryptos = $this->cryptoModel->getCryptosWithLatestPrices($limit, $offset, $sortBy, $sortOrder);
        
        // Récupère la capitalisation totale du marché
        $totalMarketCap = $this->cryptoModel->getTotalMarketCap();
        
        // Récupère l'historique de la capitalisation pour le graphique - selon la période
        $marketCapHistory = $this->cryptoModel->getMarketCapHistory($days);
        
        // Formate les données de capitalisation pour ApexCharts
        $marketCapDates = [];
        $marketCapValues = [];
        
        foreach ($marketCapHistory as $item) {
            $marketCapDates[] = date('M d', strtotime($item['date']));
            $marketCapValues[] = round($item['market_cap'] / 1e6, 2);
        }
        
        // Récupère le nombre total de cryptomonnaies pour la pagination
        $totalCryptos = $this->cryptoModel->getTotalCryptos();
        $totalPages = ceil($totalCryptos / $limit);
        
        $this->render('crypto/list', [
            'cryptos' => $cryptos,
            'totalMarketCap' => $totalMarketCap,
            'marketCapDates' => $marketCapDates,
            'marketCapValues' => $marketCapValues,
            'pagination' => [
                'page' => $page,
                'limit' => $limit,
                'total' => $totalCryptos,
                'totalPages' => $totalPages
            ],
            'sorting' => [
                'sortBy' => $sortBy,
                'sortOrder' => $sortOrder
            ]
        ]);
    }
    
    public function detailCrypto()
    {
        // Récupère le symbole depuis le paramètre URL
        $symbol = isset($_GET['symbol']) ? $_GET['symbol'] : null;
        if (!$symbol) {
            $this->redirect('/crypto');
            return;
        }
        
        // Récupère la période pour les graphiques (par défaut : 30 jours)
        $period = isset($_GET['period']) ? (int)$_GET['period'] : 30;
        $validPeriods = [1, 7, 30, 90, 365];
        $period = in_array($period, $validPeriods) ? $period : 30;
        
        // Récupère les données de la crypto
        $crypto = $this->cryptoModel->getCryptoBySymbol($symbol);
        if (!$crypto) {
            $this->redirect('/crypto');
            return;
        }
        
        // Récupère l’historique des prix pour les graphiques
        $priceHistory = $this->cryptoModel->getCryptoPriceHistory($crypto['id'], $period);
        
        // Traite les données pour les graphiques
        $chartDates = [];
        $chartPrices = [];
        $chartVolumes = [];
        
        foreach ($priceHistory as $item) {
            $chartDates[] = date('M d', strtotime($item['timestamp']));
            $chartPrices[] = $item['close'];
            $chartVolumes[] = $item['volume'] * $item['close'] / 1000000; // Convertir en millions
        }
        
        // Récupère les statistiques de marché
        $marketStats = $this->cryptoModel->getCryptoMarketStats($crypto['id']);
        
        // Récupère les cryptos similaires suggérées
        $relatedCryptos = $this->cryptoModel->getRelatedCryptos($crypto['id'], 4);
        
        // Génère des prédictions de prix sur plusieurs horizons
        $predictions = [];
        $predictionDays = [7, 14, 30];
        foreach ($predictionDays as $days) {
            $predictedPrice = predictCoinPrice($crypto['mapped_instrument'], $days);
            if ($predictedPrice !== null) {
                $currentPrice = $crypto['current_price'];
                $changeAmount = $predictedPrice - $currentPrice;
                $changePercent = ($currentPrice > 0) ? ($changeAmount / $currentPrice * 100) : 0;
                
                $predictions[$days] = [
                    'price' => $predictedPrice,
                    'change_amount' => $changeAmount,
                    'change_percent' => $changePercent
                ];
            }
        }
    
        $this->render('crypto/detail', [
            'crypto' => $crypto,
            'marketStats' => $marketStats,
            'chartDates' => $chartDates,
            'chartPrices' => $chartPrices,
            'chartVolumes' => $chartVolumes,
            'period' => $period,
            'relatedCryptos' => $relatedCryptos,
            'predictions' => $predictions,
            'predictionDays' => $predictionDays
        ]);
    }
}    