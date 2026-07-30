<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;

class Client extends Authenticatable
{
    protected $guard = 'client';

    protected $fillable = [
        'user_id','name','email','phone','company','address','password','profile_photo'
    ];

    protected $hidden = ['password', 'remember_token'];

    public function user() {
        return $this->belongsTo(User::class);
    }

    public function invoices() {
        return $this->hasMany(Invoice::class);
    }

    public function recurringInvoices() {
        return $this->hasMany(RecurringInvoice::class);
    }
}
