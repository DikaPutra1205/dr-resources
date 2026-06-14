<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ResourceStockController;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\GameAccountController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\KingdomController;
use App\Http\Controllers\Admin\ResourcePriceController;
use Illuminate\Support\Facades\Route;

// Dashboard
Route::get('/', [DashboardController::class, 'index'])->middleware('auth')->name('dashboard');
Route::get('/net-stock', [DashboardController::class, 'netStock'])->middleware('auth')->name('net-stock');

Route::get('/dashboard', function () {
    return redirect()->route('dashboard');
})->middleware('auth');

// Admin Group (Protected by auth and admin middleware)
Route::middleware(['auth', 'admin'])->group(function () {
    // Transactions - create/store admin only
    Route::get('transactions/create', [TransactionController::class, 'create'])->name('transactions.create');
    Route::post('transactions', [TransactionController::class, 'store'])->name('transactions.store');
});

// Authenticated User Routes
Route::middleware('auth')->group(function () {
    // Game Accounts (Accessible to all authenticated users)
    Route::resource('game-accounts', GameAccountController::class);

    // Calculator
    Route::get('/calculator', function () {
        return view('calculator');
    })->name('calculator.index');

    // Resource Stock (Inline Update)
    Route::patch('/accounts/{gameAccount}/stock/{resource}', [ResourceStockController::class, 'updateInline'])->name('accounts.stock.updateInline');

    // Transactions - view only for all authenticated users
    Route::get('transactions', [TransactionController::class, 'index'])->name('transactions.index');
    Route::get('transactions/{transaction}', [TransactionController::class, 'show'])->name('transactions.show');

    // Profile (Breeze)
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::resource('users', UserController::class);
    Route::resource('kingdoms', KingdomController::class);

    Route::get('prices', [ResourcePriceController::class, 'index'])->name('prices.index');
    Route::post('prices', [ResourcePriceController::class, 'update'])->name('prices.update');
});

require __DIR__.'/auth.php';
