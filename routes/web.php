<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\InventarisController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.process');
});

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [InventarisController::class, 'dashboard'])->name('dashboard');
    Route::resource('inventaris', InventarisController::class)
        ->parameters(['inventaris' => 'inventaris'])
        ->except(['destroy']);
    Route::delete('/inventaris/{inventaris}', [InventarisController::class, 'destroy'])
        ->name('inventaris.destroy')
        ->middleware('admin');
});

// Tambahkan route untuk dashboard yang menggunakan DashboardController
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::resource('inventaris', InventarisController::class)
        ->parameters(['inventaris' => 'inventaris'])
        ->except(['destroy']);
    Route::delete('/inventaris/{inventaris}', [InventarisController::class, 'destroy'])
        ->name('inventaris.destroy')
        ->middleware('admin');
});
