<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Payments\PayHeroCallbackController;
use App\Http\Controllers\Payments\SwiftWalletCallbackController;
use App\Http\Controllers\WithdrawalController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::post('/payments/payhero/callback', [PayHeroCallbackController::class, 'handle'])->name('callback.payhero');
Route::post('/payments/swiftwallet/callback', [SwiftWalletCallbackController::class, 'handle'])->name('callback.swiftwallet');
Route::post('/cashouts/payhero/callback', [WithdrawalController::class, 'handle'])->name('callback.cashout.payhero');
