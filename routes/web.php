<?php

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\Admin\ServiceController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PageController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PageController::class, 'home'])->name('home');
Route::post('/pesan', [PageController::class, 'order'])->name('order.store');
Route::get('/lacak', [PageController::class, 'track'])->name('track');

Route::middleware('guest')->group(function () {
    Route::get('/masuk', [AuthController::class, 'show'])->name('login');
    Route::post('/masuk', [AuthController::class, 'login'])->name('login.attempt');
});
Route::post('/keluar', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

Route::prefix('admin')->name('admin.')->middleware('auth')->group(function () {
    Route::get('/', DashboardController::class)->name('dashboard');
    Route::resource('layanan', ServiceController::class)->parameters(['layanan' => 'service'])->except('show')->names('services');
    Route::resource('pesanan', OrderController::class)->parameters(['pesanan' => 'order'])->except('edit')->names('orders');
});
