<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class CoinGeckoService
{
    public function getCoins($limit = 10)
    {
        $response = Http::timeout(15)->get(
            'https://api.coingecko.com/api/v3/coins/markets',
            [
                'vs_currency' => 'usd',
                'order' => 'market_cap_desc',
                'per_page' => $limit,
                'page' => 1,
                'sparkline' => false,
            ]
        );

        if ($response->failed()) {
            return [
                'error' => true,
                'status' => $response->status(),
                'message' => 'Gagal mengambil data dari CoinGecko'
            ];
        }

        return $response->json();
    }
}