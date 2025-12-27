<?php

namespace App\Http\Controllers;

use App\Models\Crypto;
use App\Services\CoinGeckoService;
use Illuminate\Http\JsonResponse;

class CryptoController extends Controller
{
    public function fetch(CoinGeckoService $service): JsonResponse
    {
        $coins = $service->getCoins(10);

        if (isset($coins['error'])) {
            return response()->json($coins, 500);
        }

        foreach ($coins as $coin) {
            Crypto::updateOrCreate(
                ['coin_id' => $coin['id']],
                [
                    'name' => $coin['name'],
                    'symbol' => $coin['symbol'],
                    'price' => $coin['current_price'],
                    'market_cap' => $coin['market_cap'],
                    'volume' => $coin['total_volume'],
                    'ath' => $coin['ath'],
                    'atl' => $coin['atl'],
                ]
            );
        }

        return response()->json([
            'status' => true,
            'message' => 'Data crypto berhasil disimpan',
            'total' => count($coins)
        ]);
    }
    public function index()
    {
        $cryptos = Crypto::get();

        return view("dashboard", compact("cryptos"));
    }
}