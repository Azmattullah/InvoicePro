<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

use Illuminate\Support\Facades\Mail;
use App\Mail\DynamicMailable;
use Illuminate\Support\Facades\URL;
use Carbon\Carbon;

class User extends Authenticatable implements MustVerifyEmail
{
    use HasFactory, Notifiable;

    /**
     * Override the default email verification notification.
     */
    public function sendEmailVerificationNotification()
    {
        $url = URL::temporarySignedRoute(
            'verification.verify',
            Carbon::now()->addMinutes(config('auth.verification.expire', 60)),
            [
                'id' => $this->getKey(),
                'hash' => sha1($this->getEmailForVerification()),
            ]
        );

        event(new \App\Events\SendDynamicEmail($this->email, 'verification', [
            'site_name' => config('app.name'),
            'user_name' => $this->name,
            'verify_url' => $url
        ]));
    }

    /**
     * Override the default password reset notification.
     */
    public function sendPasswordResetNotification($token)
    {
        $url = url(route('password.reset', [
            'token' => $token,
            'email' => $this->email,
        ], false));

        event(new \App\Events\SendDynamicEmail($this->email, 'password_reset', [
            'site_name' => config('app.name'),
            'user_name' => $this->name,
            'reset_url' => $url
        ]));
    }

    protected $fillable = [
        'name',
        'email',
        'password',
        'api_key',
        'webhook_url',
        'webhook_urls',
        'ip_whitelist',
        'role',
        'is_active',
        'profile_photo',
        'login_otp_enabled',
        'otp_code',
        'otp_expires_at',
        'is_public',
        'username',
    ];

    protected $hidden = ['password','remember_token'];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
        'otp_expires_at' => 'datetime',
        'webhook_urls' => 'array',
        'ip_whitelist' => 'array',
    ];

    public function clients() {
        return $this->hasMany(Client::class);
    }

    public function invoices() {
        return $this->hasMany(Invoice::class);
    }

    public function notifications()
    {
        return $this->hasMany(UserNotification::class);
    }

    public function subscription() {
        return $this->hasOne(Subscription::class);
    }

    /**
     * Get the current active subscription.
     */
    public function currentSubscription()
    {
        return $this->subscription()
            ->where('status', 'active')
            ->where('start_date', '<=', now())
            ->where('end_date', '>=', now())
            ->first();
    }

    public function payments() {
        return $this->hasMany(Payment::class);
    }

    public function userGateways() {
        return $this->hasMany(UserGateway::class);
    }

    public function digitalProducts() {
        return $this->hasMany(DigitalProduct::class);
    }

    public function digitalProductOrders() {
        return $this->hasMany(DigitalProductOrder::class);
    }

    public function recurringInvoices() {
        return $this->hasMany(RecurringInvoice::class);
    }

    public function products() {
        return $this->hasMany(Product::class);
    }
}

