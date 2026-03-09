<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\GiftController;
use App\Http\Controllers\TeamController;
use App\Http\Controllers\AccountController;

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProxmoxController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Admin\HomeController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\WealthFundController;
use App\Http\Controllers\WithdrawalController;
use App\Http\Controllers\Admin\WalletController;
use App\Http\Controllers\UserTransactionController;
use App\Http\Controllers\Admin\WithdrawalController as AdminWithdrawalController;
use App\Http\Controllers\Payments\DepositController;
use App\Http\Controllers\TaskController;

Route::get('/', function () {
    return view('welcome');
});
Route::get('about', function () {
    return view('about');
})->name('about');
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->middleware('verified')->name('dashboard');
    Route::get('/vip', [ProxmoxController::class, 'index'])->name('proxmox');
    Route::post('/vip', [ProxmoxController::class, 'store'])->name('proxmox.purchase');
    Route::get('/task', [TaskController::class, 'index'])->name('task');
    Route::post('/task', [TaskController::class, 'store'])->name('task.store');
    Route::get('/wealthfund', [WealthFundController::class, 'index'])->name('wealthfund');
    Route::post('/wealthfund', [WealthFundController::class, 'store'])->name('wealthfund.store');
    Route::get('deposit', [DepositController::class, 'index'])->name('deposit');
    Route::post('deposit', [DepositController::class, 'store'])->name('deposit.store');
    Route::get('withdrawal', [WithdrawalController::class, 'index'])->name('withdrawal');
    Route::post('withdrawal', [WithdrawalController::class, 'store'])->name('withdrawal.store');
    Route::get('/mine', [AccountController::class, 'index'])->name('mine');
    Route::get('/team', [TeamController::class, 'index'])->name('team');
    Route::post('/gift/redeem', [GiftController::class, 'redeem'])->name('gift.redeem');
    Route::get('/usertransactions', [UserTransactionController::class, 'index'])->name('usertransaction');
    Route::get('/profile', [ProfileController::class, 'index'])->name('profile');
    Route::get('/profile/edit', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::middleware('admin')->group(function () {
        Route::prefix('admin')->group(function () {
            Route::get('/', [HomeController::class, 'index'])->name('admin.index');
            Route::post('/generate-gift-code', [HomeController::class, 'generateGiftCode'])->name('admin.generate.giftcode');
            Route::get('/users', [UserController::class, 'index'])->name('admin.users.index');
            Route::get('/users/active', [UserController::class, 'active'])->name('admin.users.active');
            Route::get('/users/dormant', [UserController::class, 'dormant'])->name('admin.users.dormant');
            Route::get('/users/{user}', [UserController::class, 'show'])->name('admin.users.show');
            Route::get('/users/{user}', [UserController::class, 'show'])->name('admin.users.show');
            Route::post('/admin/wallet/{user}/add-balance', [WalletController::class, 'addBalance'])
                ->name('admin.wallet.addBalance');
            Route::get('/withdrawal', [AdminWithdrawalController::class, 'index'])->name('admin.withdrawal.index');
            Route::post('/withdrawal/{withdrawal}/approve', [AdminWithdrawalController::class, 'approve'])
                ->name('admin.withdrawal.approve');

            Route::post('/withdrawal/{withdrawal}/reject', [AdminWithdrawalController::class, 'reject'])
                ->name('admin.withdrawal.reject');

            Route::get('/withdrawal/pending', [AdminWithdrawalController::class, 'pending'])->name('admin.withdrawal.pending');
            Route::get('/withdrawal/approved', [AdminWithdrawalController::class, 'approved'])->name('admin.withdrawal.approved');
        });
    });
});

require __DIR__ . '/auth.php';
