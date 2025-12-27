<?php

use App\Http\Controllers\CryptoController;
use App\Http\Controllers\ProfileController;
use App\Services\CoinGeckoService;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});
Route::get('/test-api', function (CoinGeckoService $service) {
    return response()->json($service->getCoins(5));
});
Route::get('/fetch-crypto', [CryptoController::class, 'fetch']);



Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [CryptoController::class, 'index'])->name('dashboard');
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
