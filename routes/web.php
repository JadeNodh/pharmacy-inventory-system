<?php

use App\Http\Controllers\InventoryController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\MedicineController;
use App\Http\Controllers\ReportController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'show'])->name('login');
    Route::post('/login', [LoginController::class, 'store']);
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [LoginController::class, 'destroy'])->name('logout');

    Route::redirect('/', '/medicines');
    Route::resource('medicines', MedicineController::class)->except('show');
    Route::resource('inventories', InventoryController::class)->except('show');

    Route::controller(ReportController::class)->prefix('reports')->name('reports.')->group(function () {
        Route::get('/medicines', 'medicines')->name('medicines');
        Route::get('/expiry', 'expiry')->name('expiry');
        Route::get('/low-stock', 'lowStock')->name('lowstock');
        Route::get('/inventory', 'inventory')->name('inventory');
        Route::get('/search', 'search')->name('search');
    });
});
