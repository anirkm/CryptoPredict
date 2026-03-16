<?php
namespace Controllers;

use Models\Index;

require_once __DIR__ . '/../Utils/PredictionCrypto.php';

class IndexController extends BaseController
{
    public function __construct()
    {
        parent::__construct();
    }

    public function index()
    {
        $cryptoModel = new Index();
        $cryptoData = $cryptoModel->fetchData();

        $btc_prediction = predictCoinPrice('BTC-USDT', 7);

        $this->render('home', ['cryptoData' => $cryptoData, 'btc_prediction' => $btc_prediction]);
    }


    public function privacyPolicy()
    {

        $this->render('privacypolicy');

    }


    public function tos()
    {


        $this->render('termsofservice');
    }
}