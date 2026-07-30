<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\V1\ClientApiController;
use App\Http\Controllers\Api\V1\ProductApiController;
use App\Http\Controllers\Api\V1\InvoiceApiController;
use App\Http\Controllers\Api\V1\PaymentApiController;
use App\Http\Controllers\Api\V1\AuthApiController;

Route::prefix('v1')->group(function () {
    Route::post('login', [AuthApiController::class, 'login']);
});

Route::prefix('v1')->middleware('api_auth')->group(function () {
    // Clients
    Route::get('clients', [ClientApiController::class, 'index']);
    Route::post('clients', [ClientApiController::class, 'store']);
    Route::put('clients/{id}', [ClientApiController::class, 'update']);
    Route::delete('clients/{id}', [ClientApiController::class, 'destroy']);

    // Products
    Route::get('products', [ProductApiController::class, 'index']);
    Route::post('products', [ProductApiController::class, 'store']);
    Route::put('products/{id}', [ProductApiController::class, 'update']);
    Route::delete('products/{id}', [ProductApiController::class, 'destroy']);

    // Invoices
    Route::get('invoices', [InvoiceApiController::class, 'index']);
    Route::get('invoices/{id}', [InvoiceApiController::class, 'show']);
    Route::post('invoices', [InvoiceApiController::class, 'store']);
    Route::patch('invoices/{id}/status', [InvoiceApiController::class, 'updateStatus']);
    Route::delete('invoices/{id}', [InvoiceApiController::class, 'destroy']);

    // Payments
    Route::get('payments', [PaymentApiController::class, 'index']);
    Route::post('payments', [PaymentApiController::class, 'store']);
});
