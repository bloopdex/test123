<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\PurchaseController;
use App\Http\Controllers\SaleController;
use Illuminate\Support\Facades\Route;

// === Langue (accessible sans auth) ===
Route::get('/lang/{locale}', function (string $locale) {
    if (in_array($locale, ['fr', 'ar'])) {
        session(['locale' => $locale]);
    }
    return redirect()->back();
})->name('lang.switch');

// === Authentification (accessible sans auth) ===
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login']);
});

Route::post('/logout', [LoginController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// === Routes protégées ===
Route::middleware('auth')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    Route::resource('categories', CategoryController::class);
    Route::resource('products', ProductController::class);
    Route::resource('clients', ClientController::class);
    Route::resource('sales', SaleController::class);

    Route::post('/sales/add-temp', [SaleController::class, 'addTemp'])->name('sales.add-temp');
    Route::post('/sales/remove-temp', [SaleController::class, 'removeTemp'])->name('sales.remove-temp');

    Route::get('/products/{product}/buy', [ProductController::class, 'buy'])->name('products.buy');
    Route::post('/products/{product}/purchase', [PurchaseController::class, 'store'])->name('products.purchase');
});
