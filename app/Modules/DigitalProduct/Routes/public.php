<?php

use App\Modules\DigitalProduct\Controllers\Public\StoreController;
use Illuminate\Support\Facades\Route;

Route::get('/', [StoreController::class, 'index'])->name('index');
Route::get('/product/{slug}', [StoreController::class, 'showProduct'])->name('product');
Route::post('/checkout/{slug}', [StoreController::class, 'checkout'])->name('checkout');
Route::get('/order/{hash}/payment', [StoreController::class, 'payment'])->name('payment');
Route::post('/order/{hash}/process', [StoreController::class, 'process'])->name('process');
Route::get('/order/{hash}/success', [StoreController::class, 'success'])->name('success');
Route::get('/order/{hash}/download', [StoreController::class, 'download'])->name('download');
