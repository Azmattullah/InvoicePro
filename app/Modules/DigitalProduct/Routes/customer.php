<?php

use App\Modules\DigitalProduct\Controllers\Customer\DigitalProductController;
use App\Modules\DigitalProduct\Controllers\Customer\OrderController;
use Illuminate\Support\Facades\Route;

Route::get('/', [DigitalProductController::class, 'index'])->name('index');
Route::get('/create', [DigitalProductController::class, 'create'])->name('create');
Route::post('/', [DigitalProductController::class, 'store'])->name('store');
Route::get('/{product}/edit', [DigitalProductController::class, 'edit'])->name('edit');
Route::put('/{product}', [DigitalProductController::class, 'update'])->name('update');
Route::delete('/{product}', [DigitalProductController::class, 'destroy'])->name('destroy');

// Vendor-side order & transaction management
Route::get('/orders', [OrderController::class, 'index'])->name('orders');
Route::get('/transactions', [OrderController::class, 'transactions'])->name('transactions');
Route::post('/orders/{order}/accept-refund', [OrderController::class, 'acceptRefund'])->name('orders.accept-refund');
Route::post('/orders/{order}/deny-refund', [OrderController::class, 'denyRefund'])->name('orders.deny-refund');
