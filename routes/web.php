<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\InstallerController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboard;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\Admin\InvoiceController as AdminInvoiceController;
use App\Http\Controllers\Admin\PlanController as AdminPlanController;
use App\Http\Controllers\Admin\PaymentController as AdminPaymentController;
use App\Http\Controllers\Admin\SubscriptionController as AdminSubscriptionController;
use App\Http\Controllers\Admin\ContactController as AdminContactController;
use App\Http\Controllers\Admin\TelegramController;
use App\Http\Controllers\Admin\MailTemplateController;
use App\Http\Controllers\Admin\ReminderController as AdminReminderController;
use App\Http\Controllers\User\DashboardController as UserDashboard;
use App\Http\Controllers\User\ClientController;
use App\Http\Controllers\User\InvoiceController as UserInvoiceController;
use App\Http\Controllers\User\SubscriptionController;
use App\Http\Controllers\User\PaymentController;
use App\Http\Controllers\User\UserGatewayController;
use App\Http\Controllers\User\ProfileController;
use App\Http\Controllers\User\AnalyticsController;
use App\Http\Controllers\Public\PaymentController as PublicPaymentController;

use App\Http\Controllers\Public\ContactController;
use App\Http\Controllers\Public\PageController as PublicPageController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/contact', [ContactController::class, 'show'])->name('public.contact');
Route::post('/contact', [ContactController::class, 'submit'])->name('public.contact.submit');

Route::get('/pages/{slug}', [PublicPageController::class, 'show'])->name('public.pages.show');
Route::get('/lang/{locale}', [\App\Http\Controllers\LanguageController::class, 'switch'])->name('lang.switch');

Route::get('/dashboard', function () {
    if (!auth()->check()) return redirect('/login');
    return auth()->user()->role === 'admin' 
        ? redirect()->route('admin.dashboard') 
        : redirect()->route('user.dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

// Installation Routes
Route::get('/install', [InstallerController::class, 'index']);
Route::post('/install', [InstallerController::class, 'store']);

// Authentication Routes
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\Auth\ResetPasswordController;
use App\Http\Controllers\Auth\VerificationController;

Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login'])->name('login.submit');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
Route::post('/register', [RegisterController::class, 'register']);

// Password Reset Routes
Route::get('password/reset', [ForgotPasswordController::class, 'showLinkRequestForm'])->name('password.request');
Route::post('password/email', [ForgotPasswordController::class, 'sendResetLinkEmail'])->name('password.email');
Route::get('password/reset/{token}', [ResetPasswordController::class, 'showResetForm'])->name('password.reset');
Route::post('password/reset', [ResetPasswordController::class, 'reset'])->name('password.update');

// Email Verification Routes
Route::middleware(['auth'])->group(function () {
    Route::get('email/verify', [VerificationController::class, 'show'])->name('verification.notice');
    Route::get('email/verify/{id}/{hash}', [VerificationController::class, 'verify'])->name('verification.verify')->middleware(['signed', 'throttle:6,1']);
    Route::post('email/resend', [VerificationController::class, 'resend'])->name('verification.resend')->middleware(['throttle:6,1']);
});

// Public Invoice Payment
Route::get('/pay/invoice/{hash}', [PublicPaymentController::class, 'show'])->name('public.invoice.pay');
Route::get('/pay/invoice/{hash}/pdf', [PublicPaymentController::class, 'download'])->name('public.invoice.pdf');

Route::post('/pay/invoice/{hash}/checkout', [PublicPaymentController::class, 'checkout'])->name('public.invoice.checkout');
Route::get('/pay/invoice/{hash}/success', [PublicPaymentController::class, 'success'])->name('public.invoice.success');
Route::post('/pay/invoice/{hash}/proof', [PublicPaymentController::class, 'submitProof'])->name('public.invoice.proof');

// Admin Routes
use App\Http\Controllers\Admin\PageController as AdminPageController;

Route::middleware(['auth', 'role:admin', 'verified'])->prefix('admin')->name('admin.')->group(function () {
    Route::resource('/pages', AdminPageController::class);
    Route::get('/dashboard', [AdminDashboard::class, 'index'])->name('dashboard');
    Route::resource('/users', AdminUserController::class)->except(['show']);
    Route::resource('/invoices', AdminInvoiceController::class)->only(['index', 'show', 'destroy']);
    Route::resource('/plans', AdminPlanController::class)->except(['show']);
    Route::get('/payments', [AdminPaymentController::class, 'index'])->name('payments.index');
    Route::post('/payments/{payment}/approve', [AdminPaymentController::class, 'approve'])->name('payments.approve');
    Route::post('/payments/{payment}/reject', [AdminPaymentController::class, 'reject'])->name('payments.reject');

    Route::get('/subscriptions', [AdminSubscriptionController::class, 'index'])->name('subscriptions.index');
    Route::post('/subscriptions/{payment}/approve', [AdminSubscriptionController::class, 'approve'])->name('subscriptions.approve');
    Route::post('/subscriptions/{payment}/reject', [AdminSubscriptionController::class, 'reject'])->name('subscriptions.reject');
    
    Route::get('/telegram/settings', [TelegramController::class, 'edit'])->name('telegram.settings');
    Route::post('/telegram/settings', [TelegramController::class, 'update'])->name('telegram.update');

    Route::get('/settings', [\App\Http\Controllers\Admin\SystemSettingController::class, 'index'])->name('settings.index');
    Route::post('/settings', [\App\Http\Controllers\Admin\SystemSettingController::class, 'update'])->name('settings.update');

    Route::get('/reminders', [AdminReminderController::class, 'index'])->name('reminders.index');
    Route::post('/reminders/{reminder}/resend', [AdminReminderController::class, 'resend'])->name('reminders.resend');
    Route::post('/settings/test-smtp', [\App\Http\Controllers\Admin\SystemSettingController::class, 'testSmtp'])->name('settings.test-smtp');

    Route::get('/settings/payment-gateway', [\App\Http\Controllers\Admin\SystemSettingController::class, 'paymentGateway'])->name('settings.payment-gateway');
    Route::post('/settings/payment-gateway', [\App\Http\Controllers\Admin\SystemSettingController::class, 'updatePaymentGateway'])->name('settings.payment-gateway.update');

    Route::get('/mail-templates', [MailTemplateController::class, 'index'])->name('mail-templates.index');
    Route::get('/mail-templates/{template}/edit', [MailTemplateController::class, 'edit'])->name('mail-templates.edit');
    Route::put('/mail-templates/{template}', [MailTemplateController::class, 'update'])->name('mail-templates.update');

    // Contact Messages
    Route::get('/contacts', [AdminContactController::class, 'index'])->name('contacts.index');
    Route::post('/contacts/{contact}/resolve', [AdminContactController::class, 'resolve'])->name('contacts.resolve');
    Route::delete('/contacts/{contact}', [AdminContactController::class, 'delete'])->name('contacts.delete');

    // Impersonation
    Route::get('/users/{user}/login-as', [AdminUserController::class, 'loginAs'])->name('users.login-as');

    // System diagnostics hidden from UI

    // Profile Settings
    Route::get('/profile', [\App\Http\Controllers\Admin\ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [\App\Http\Controllers\Admin\ProfileController::class, 'update'])->name('profile.update');
    Route::get('/profile/security', [\App\Http\Controllers\Admin\ProfileController::class, 'security'])->name('profile.security');
    Route::put('/profile/security', [\App\Http\Controllers\Admin\ProfileController::class, 'updateSecurity'])->name('profile.password');

    // Addon Management
    Route::get('/addons', [\App\Http\Controllers\Admin\AddonController::class, 'index'])->name('addons.index');
    Route::post('/addons/import', [\App\Http\Controllers\Admin\AddonController::class, 'import'])->name('addons.import');
    Route::post('/addons/{addon}/toggle', [\App\Http\Controllers\Admin\AddonController::class, 'toggle'])->name('addons.toggle');
    Route::delete('/addons/{addon}', [\App\Http\Controllers\Admin\AddonController::class, 'destroy'])->name('addons.destroy');
});

// OTP Verification
use App\Http\Controllers\Auth\OtpController;
Route::get('/verify-otp', [OtpController::class, 'showVerificationForm'])->name('auth.otp.form');
Route::post('/verify-otp', [OtpController::class, 'verify'])->name('auth.otp.verify');
Route::get('/resend-otp', [OtpController::class, 'resend'])->name('auth.otp.resend');

// Public Profiles
use App\Http\Controllers\Public\PublicProfileController;
Route::get('/p/{username}', [PublicProfileController::class, 'show'])->name('public.profile');

// Back to Admin (Needs to be accessible when impersonating)
Route::middleware(['auth'])->get('/back-to-admin', [AdminUserController::class, 'backToAdmin'])->name('admin.back-to-admin');

// User Routes
use App\Http\Controllers\User\UserNotificationController;

Route::middleware(['auth', 'role:user', 'verified'])->prefix('user')->name('user.')->group(function () {
    // Notifications
    Route::get('/notifications', [UserNotificationController::class, 'index'])->name('notifications.index');
    Route::get('/notifications/check', [UserNotificationController::class, 'check'])->name('notifications.check');
    Route::post('/notifications/{notification}/read', [UserNotificationController::class, 'markAsRead'])->name('notifications.read');
    Route::get('/dashboard', [UserDashboard::class, 'index'])->name('dashboard');
    Route::middleware(['active_plan'])->group(function () {
        Route::resource('/clients', ClientController::class);
        Route::get('/invoices/check-stock', [UserInvoiceController::class, 'checkStock'])->name('invoices.check-stock');
        Route::post('/invoices/check-stock', [UserInvoiceController::class, 'checkStock'])->name('invoices.check-stock.post');
        Route::resource('/invoices', UserInvoiceController::class);
        Route::post('/invoices/{invoice}/mark-as-paid', [UserInvoiceController::class, 'markAsPaid'])->name('invoices.mark-as-paid');
        Route::post('/invoices/{invoice}/mark-as-rejected', [UserInvoiceController::class, 'markAsRejected'])->name('invoices.mark-as-rejected');
        Route::resource('/recurring-invoices', \App\Http\Controllers\User\RecurringInvoiceController::class);
        Route::post('/recurring-invoices/{recurring_invoice}/toggle', [\App\Http\Controllers\User\RecurringInvoiceController::class, 'toggle'])->name('recurring-invoices.toggle');
        Route::resource('/products', \App\Http\Controllers\User\ProductController::class);
        Route::resource('/gateways', UserGatewayController::class)->except(['show', 'create', 'edit']);
        Route::post('/gateways/{gateway}/toggle', [UserGatewayController::class, 'toggle'])->name('gateways.toggle');

        // Analytics
        Route::get('/reports', [AnalyticsController::class, 'index'])->name('reports.index');
        Route::get('/reports/api', [AnalyticsController::class, 'apiData'])->name('reports.api_data');
    });

    Route::get('/invoices/{invoice}/download', [UserInvoiceController::class, 'download'])->name('invoices.download');
    Route::get('/subscription', [SubscriptionController::class, 'index'])->name('subscription.index');
    Route::get('/subscription/purchase', [SubscriptionController::class, 'purchase'])->name('subscription.purchase');
    Route::get('/subscription/checkout', [SubscriptionController::class, 'checkout'])->name('subscription.checkout');
    Route::post('/subscription/process', [SubscriptionController::class, 'process'])->name('subscription.process');
    Route::post('/subscription/payment', [SubscriptionController::class, 'payment'])->name('subscription.payment');
    Route::get('/subscription/success', [SubscriptionController::class, 'success'])->name('subscription.success');

    // Payments
    Route::get('/payments', [PaymentController::class, 'index'])->name('payments.index');

    // Settings / Profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::get('/profile/security', [ProfileController::class, 'security'])->name('profile.security');
    Route::put('/profile/security', [ProfileController::class, 'updateSecurity'])->name('profile.security.update');
    Route::post('/profile/security/otp', [ProfileController::class, 'updateOtpStatus'])->name('profile.security.otp');
    Route::put('/profile/privacy', [ProfileController::class, 'updatePrivacySettings'])->name('profile.privacy.update');
    Route::get('/profile/notifications', [ProfileController::class, 'notifications'])->name('profile.notifications');
    Route::put('/profile/notifications', [ProfileController::class, 'updateNotifications'])->name('profile.notifications.update');

    // API Management
    Route::get('/api', [\App\Http\Controllers\User\ApiController::class, 'index'])->name('api.index');
    Route::post('/api/key', [\App\Http\Controllers\User\ApiController::class, 'updateKey'])->name('api.update-key');
    Route::post('/api/settings', [\App\Http\Controllers\User\ApiController::class, 'updateSettings'])->name('api.update-settings');
});
// Client Portal Routes
use App\Http\Controllers\Client\AuthController as ClientAuthController;
use App\Http\Controllers\Client\InvoiceController as ClientInvoiceController;
use App\Http\Controllers\Client\ProductController as ClientProductController;
use App\Http\Controllers\Client\OrderController as ClientOrderController;
use App\Http\Controllers\Client\ProfileController as ClientProfileController;

Route::prefix('client')->name('client.')->group(function () {
    Route::get('/login', [ClientAuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [ClientAuthController::class, 'login'])->name('login.submit');
    Route::post('/logout', [ClientAuthController::class, 'logout'])->name('logout');

    Route::middleware(['auth.client'])->group(function () {
        Route::get('/dashboard', [ClientInvoiceController::class, 'index'])->name('dashboard');
        Route::get('/invoices', [ClientInvoiceController::class, 'index'])->name('invoices.index');
        Route::get('/products', [ClientProductController::class, 'index'])->name('products.index');
        Route::get('/orders', [ClientOrderController::class, 'index'])->name('orders.index');
        Route::get('/orders/{hash}', [ClientOrderController::class, 'show'])->name('orders.show');
        Route::get('/profile', [ClientProfileController::class, 'edit'])->name('profile.edit');
        Route::put('/profile', [ClientProfileController::class, 'update'])->name('profile.update');
        Route::put('/profile/password', [ClientProfileController::class, 'updatePassword'])->name('profile.password');
        Route::post('/orders/{hash}/refund-request', [ClientOrderController::class, 'requestRefund'])->name('orders.refund-request');
    });
});
