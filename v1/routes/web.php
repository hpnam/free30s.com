<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Auth\SocialLoginController;
use App\Http\Controllers\Wallet\DashboardController as WalletDashboardController;
use App\Http\Controllers\Wallet\DepositController;
use App\Http\Controllers\Wallet\TransactionsController;
use App\Http\Controllers\Wallet\WithdrawController;
use Mcamara\LaravelLocalization\Facades\LaravelLocalization;
use App\Http\Controllers\Order\BoosterServiceOrderController;
use App\Http\Controllers\Admin\BoosterServiceController;
use App\Http\Controllers\Admin\BoosterServiceOrderController as AdminBoosterServiceOrderController;
use App\Http\Controllers\Admin\PlatformController;
use App\Http\Controllers\Admin\ServiceCategoryController;
use App\Http\Controllers\WorkspaceController;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware('guest')->group(function () {
    Route::get('auth/{provider}/redirect', [SocialLoginController::class, 'redirect'])
        ->whereIn('provider', ['google', 'facebook', 'linkedin'])
        ->name('social.redirect');

    Route::get('auth/{provider}/callback', [SocialLoginController::class, 'callback'])
        ->whereIn('provider', ['google', 'facebook', 'linkedin'])
        ->name('social.callback');
});

Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
])->group(function () {
    Route::get('/dashboard', DashboardController::class)->name('dashboard');
});

// Admin Routes
Route::middleware(['admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::resource('users', \App\Http\Controllers\Admin\UserController::class);
});

Route::group([
    'prefix' => LaravelLocalization::setLocale(),
    'middleware' => ['web'],
], function () {
    // Guest pages
    Route::view('/', 'welcome')->name('home');

    // Public order creation and submission
    Route::redirect('orders/create', 'orders/fast-sampling')->name('orders.create');
    Route::get('orders/fast-sampling', [BoosterServiceOrderController::class, 'create'])->name('orders.fast-sampling');
    Route::post('orders', [BoosterServiceOrderController::class, 'store'])->name('orders.store');

    // Protected pages
    Route::middleware(['auth', 'verified'])->group(function () {
        Route::get('/dashboard', DashboardController::class)->name('dashboard');
        Route::get('workspace', WorkspaceController::class)->name('workspace');

        // Booster Service Order Routes for Users
        Route::get('orders', [BoosterServiceOrderController::class, 'index'])->name('orders.index');

        Route::prefix('wallet')->name('wallet.')->group(function () {
            Route::get('/', WalletDashboardController::class)->name('dashboard');
            Route::get('/transactions', TransactionsController::class)->name('transactions');
            Route::get('/deposit', [DepositController::class, 'create'])->name('deposit');
            Route::post('/deposit', [DepositController::class, 'store'])->name('deposit.store');
            Route::get('/withdraw', [WithdrawController::class, 'create'])->name('withdraw');
            Route::post('/withdraw', [WithdrawController::class, 'store'])->name('withdraw.store');
        });
    });

    // Protected pages
    Route::middleware(['auth', 'verified'])->group(function () {
        // Admin Routes
        Route::middleware(['admin'])->prefix('admin')->name('admin.')->group(function () {
            Route::resource('users', \App\Http\Controllers\Admin\UserController::class)->except(['index']);
            Route::get('orders', [AdminBoosterServiceOrderController::class, 'index'])->name('orders.index');
            Route::patch('orders/{order}/status', [AdminBoosterServiceOrderController::class, 'updateStatus'])->name('orders.update-status');
            Route::get('transactions', [\App\Http\Controllers\Admin\TransactionController::class, 'index'])->name('transactions.index');
            Route::post('transactions/{transaction}/confirm', [\App\Http\Controllers\Admin\TransactionController::class, 'confirm'])->name('transactions.confirm');
            Route::post('transactions/{transaction}/reject', [\App\Http\Controllers\Admin\TransactionController::class, 'reject'])->name('transactions.reject');
        });
    });

    // Booster Service Routes
    Route::middleware(['auth:sanctum', config('jetstream.auth_session'), 'verified'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        // You can add the 'is_admin' middleware here if needed
        Route::resource('booster-services', BoosterServiceController::class);
        Route::resource('service-categories', ServiceCategoryController::class);
        Route::resource('platforms', PlatformController::class);
    });  
});
