<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MobileApp\AuthController;
use App\Http\Controllers\MobileApp\DashboardController;
use App\Http\Controllers\MobileApp\ClientController;
use App\Http\Controllers\MobileApp\InvoiceController;
use App\Http\Controllers\MobileApp\ProductController;
use App\Http\Controllers\MobileApp\PaymentController;
use App\Http\Controllers\MobileApp\GatewayController;
use App\Http\Controllers\MobileApp\SubscriptionController;
use App\Http\Controllers\MobileApp\ProfileController;
use App\Http\Controllers\MobileApp\RecurringInvoiceController;
use App\Http\Controllers\MobileApp\NotificationController;
use App\Http\Controllers\MobileApp\AnalyticsController;
use App\Http\Controllers\MobileApp\ApiController;
use App\Http\Controllers\MobileApp\OrderController;
use App\Http\Controllers\MobileApp\DigitalProductController;



/*
|--------------------------------------------------------------------------
| Mobile App Routes
|--------------------------------------------------------------------------
*/

// Public Auth Routes
Route::post('/login', [AuthController::class, 'login']);
Route::post('/register', [AuthController::class, 'register']);
Route::post('/password/email', [AuthController::class, 'forgotPassword']);
Route::post('/password/reset', [AuthController::class, 'resetPassword']);
Route::post('/email/resend', [AuthController::class, 'resendVerificationEmail']);

// Protected Merchant Routes
Route::middleware('api_auth')->group(function () {
    
    // Dashboard & Profile
    Route::get('/dashboard', [DashboardController::class, 'index']);
    Route::get('/profile', [ProfileController::class, 'show']);
    Route::get('/profile/photo', [ProfileController::class, 'getPhoto']);
    Route::put('/profile', [ProfileController::class, 'update']);
    Route::put('/profile/password', [ProfileController::class, 'updatePassword']);
    
    // Clients
    Route::get('/clients', [ClientController::class, 'index']);
    Route::post('/clients', [ClientController::class, 'store']);
    Route::get('/clients/{id}', [ClientController::class, 'show']);
    Route::put('/clients/{id}', [ClientController::class, 'update']);
    Route::delete('/clients/{id}', [ClientController::class, 'destroy']);
    
    // Invoices
    Route::get('/invoices', [InvoiceController::class, 'index']);
    Route::post('/invoices', [InvoiceController::class, 'store']);
    Route::get('/invoices/{id}', [InvoiceController::class, 'show']);
    Route::put('/invoices/{id}', [InvoiceController::class, 'update']);
    Route::patch('/invoices/{id}/status', [InvoiceController::class, 'updateStatus']);

    Route::delete('/invoices/{id}', [InvoiceController::class, 'destroy']);
    
    // Products
    Route::get('/products', [ProductController::class, 'index']);
    Route::post('/products', [ProductController::class, 'store']);
    Route::get('/products/{id}', [ProductController::class, 'show']);
    Route::put('/products/{id}', [ProductController::class, 'update']);
    Route::delete('/products/{id}', [ProductController::class, 'destroy']);
    
    // Digital Products
    Route::middleware('digital_products_enabled')->group(function () {
        Route::get('/digital-products', [DigitalProductController::class, 'index']);
        Route::post('/digital-products', [DigitalProductController::class, 'store']);
        Route::get('/digital-products/{id}', [DigitalProductController::class, 'show']);
        Route::put('/digital-products/{id}', [DigitalProductController::class, 'update']);
        Route::delete('/digital-products/{id}', [DigitalProductController::class, 'destroy']);
        
        // Orders (Digital Products)
        Route::get('/orders', [OrderController::class, 'index']);
        Route::get('/orders/{id}', [OrderController::class, 'show']);
        Route::patch('/orders/{id}/status', [OrderController::class, 'updateStatus']);
    });

    
    // Payments & Gateways
    Route::get('/payments', [PaymentController::class, 'index']);
    Route::get('/gateways', [GatewayController::class, 'index']);
    Route::post('/gateways/{id}/toggle', [GatewayController::class, 'toggle']);
    Route::delete('/gateways/{id}', [GatewayController::class, 'destroy']);
    
    // Subscriptions
    Route::get('/subscription', [SubscriptionController::class, 'index']);
    Route::get('/subscription/plans', [SubscriptionController::class, 'plans']);
    Route::post('/subscription/process', [SubscriptionController::class, 'process']);

    
    // Recurring Invoices

    Route::get('/recurring-invoices', [RecurringInvoiceController::class, 'index']);
    Route::post('/recurring-invoices/{id}/toggle', [RecurringInvoiceController::class, 'toggle']);
    
    // Notifications
    Route::get('/notifications', [NotificationController::class, 'index']);
    Route::get('/notifications/unread-count', [NotificationController::class, 'unreadCount']);
    Route::post('/notifications/{id}/read', [NotificationController::class, 'markAsRead']);
    
    // Analytics
    Route::get('/reports', [AnalyticsController::class, 'index']);
    
    // API & Settings
    Route::get('/api-settings', [ApiController::class, 'index']);
    
    Route::post('/logout', [AuthController::class, 'logout']);
});
