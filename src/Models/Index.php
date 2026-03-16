<?php
namespace Models;

use GuzzleHttp\Client;

class Index
{
    public function fetchData(): array
    {
        $client = new Client();
        try {
            $response = $client->request('GET', 'https://data-api.coindesk.com/asset/v2/metadata', [
                'query' => [
                    'assets' => 'BTC,ETH,SOL,ADA,BNB,XRP,TRX,TON,USDT,AVAX',
                    'asset_lookup_priority' => 'SYMBOL',
                    'groups' => 'ID,BASIC,SUPPLY,PRICE,MKT_CAP,VOLUME,CHANGE,TOPLIST_RANK'
                ]
            ]);
            $data = json_decode($response->getBody(), true);
            return $data['Data'] ?? [];
        } catch (\Exception $e) {
            error_log("Failed to fetch CoinDesk API data: " . $e->getMessage());
            return [];
        }
    }
}