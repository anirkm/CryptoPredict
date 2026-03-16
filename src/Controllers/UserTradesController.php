<?php
namespace Controllers;

use Models\UserTrades;
use Models\Crypto;

class UserTradesController extends BaseController
{
    private $userTradesModel;
    private $cryptoModel;

    public function __construct()
    {
        parent::__construct();
        $this->userTradesModel = new UserTrades();
        $this->cryptoModel = new Crypto();
    }

    public function listTrades()
    {
        // Vérifie si l'utilisateur est connecté
        if (!$this->user) {
            header('Location: /login');
            exit;
        }

        $trades = $this->userTradesModel->getTradesByUserId($this->user['id']);
        $cryptos = $this->cryptoModel->getAllCryptos();
        $this->render('user/trades', [
            'trades' => $trades,
            'cryptos' => $cryptos
        ]);
    }

    public function addTrade()
    {
        // Vérifie si l'utilisateur est connecté
        if (!$this->user) {
            header('Location: /login');
            exit;
        }

        // Vérifie si la requête est de type POST
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $type = $_POST['type'] ?? '';
            $amount = filter_var($_POST['amount'] ?? '', FILTER_VALIDATE_FLOAT);
            $price = filter_var($_POST['price'] ?? '', FILTER_VALIDATE_FLOAT);
            $cryptoId = filter_var($_POST['crypto_id'] ?? '', FILTER_VALIDATE_INT);

            // Valide les données d'entrée
            if (
                !in_array($type, ['buy', 'sell']) ||
                $amount === false || $amount <= 0 ||
                $price === false || $price <= 0 ||
                $cryptoId === false || $cryptoId <= 0
            ) {
                $cryptos = $this->cryptoModel->getAllCryptos();
                $this->render('user/add_trade', [
                    'error' => 'Données d\'entrée invalides. Veuillez vérifier vos valeurs et réessayer.',
                    'cryptos' => $cryptos
                ]);
                return;
            }

            $success = $this->userTradesModel->addTrade($this->user['id'], $type, $amount, $price, $cryptoId);
            if ($success) {
                header('Location: /users/trades');
                exit;
            } else {
                $cryptos = $this->cryptoModel->getAllCryptos();
                $this->render('user/add_trade', [
                    'error' => 'Échec de l\'ajout du trade. Veuillez réessayer.',
                    'cryptos' => $cryptos
                ]);
            }
        } else {
            // Affiche le formulaire d'ajout
            $cryptos = $this->cryptoModel->getAllCryptos();
            $this->render('user/add_trade', ['cryptos' => $cryptos]);
        }
    }

    public function handleEditTrade($tradeId)
    {
        // Vérifie si l'utilisateur est connecté
        if (!$this->user) {
            header('Location: /login');
            exit;
        }

        $trade = $this->userTradesModel->getTradeById($tradeId);
        // Vérifie si le trade existe et appartient à l'utilisateur
        if (!$trade || $trade['user_id'] !== $this->user['id']) {
            header('Location: /users/trades');
            exit;
        }

        // Vérifie si la requête est de type POST
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            // Gère la soumission du formulaire
            $type = $_POST['type'] ?? '';
            $amount = filter_var($_POST['amount'] ?? '', FILTER_VALIDATE_FLOAT);
            $price = filter_var($_POST['price'] ?? '', FILTER_VALIDATE_FLOAT);
            $cryptoId = filter_var($_POST['crypto_id'] ?? '', FILTER_VALIDATE_INT);

            // Valide les données d'entrée
            if (
                !in_array($type, ['buy', 'sell']) ||
                $amount === false || $amount <= 0 ||
                $price === false || $price <= 0 ||
                $cryptoId === false || $cryptoId <= 0
            ) {
                $cryptos = $this->cryptoModel->getAllCryptos();
                $this->render('user/edit_trade', [
                    'error' => 'Données d\'entrée invalides. Veuillez vérifier vos valeurs et réessayer.',
                    'trade' => $trade,
                    'cryptos' => $cryptos
                ]);
                return;
            }

            $success = $this->userTradesModel->updateTrade($tradeId, $type, $amount, $price, $cryptoId);
            if ($success) {
                header('Location: /users/trades');
                exit;
            } else {
                $cryptos = $this->cryptoModel->getAllCryptos();
                $this->render('user/edit_trade', [
                    'error' => 'Échec de la mise à jour du trade. Veuillez réessayer.',
                    'trade' => $trade,
                    'cryptos' => $cryptos
                ]);
            }
        } else {
            // Affiche le formulaire d'édition
            $cryptos = $this->cryptoModel->getAllCryptos();
            $this->render('user/edit_trade', ['trade' => $trade, 'cryptos' => $cryptos]);
        }
    }

    public function deleteTrade($tradeId)
    {
        // Vérifie si l'utilisateur est connecté
        if (!$this->user) {
            header('Location: /login');
            exit;
        }

        $trade = $this->userTradesModel->getTradeById($tradeId);
        // Vérifie si le trade existe et appartient à l'utilisateur avant de le supprimer
        if ($trade && $trade['user_id'] === $this->user['id']) {
            $this->userTradesModel->deleteTrade($tradeId);
        }
        header('Location: /users/trades');
        exit;
    }
}