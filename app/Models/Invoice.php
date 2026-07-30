<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

use Illuminate\Support\Str;

class Invoice extends Model
{
    protected $fillable = [
        'user_id','client_id','invoice_number','payment_hash','invoice_date',
        'due_date','subtotal','tax','tax_rate','total','status','notes',
        'promo_code','discount_amount','currency_code','currency_symbol',
        'reminder_enabled','reminder_settings'
    ];

    protected static function booted()
    {
        static::creating(function ($invoice) {
            $invoice->payment_hash = Str::random(64);
        });
    }

    protected $casts = [
        'invoice_date' => 'date',
        'due_date' => 'date',
        'reminder_enabled' => 'boolean',
        'reminder_settings' => 'array',
    ];

    public function items() {
        return $this->hasMany(InvoiceItem::class);
    }

    public function client() {
        return $this->belongsTo(Client::class);
    }

    public function user() {
        return $this->belongsTo(User::class);
    }

    public function paymentLogs() {
        return $this->hasMany(InvoicePaymentLog::class);
    }

    public function recurringInvoice() {
        return $this->belongsTo(RecurringInvoice::class);
    }

    public function reminders()
    {
        return $this->hasMany(InvoiceReminder::class);
    }
}

