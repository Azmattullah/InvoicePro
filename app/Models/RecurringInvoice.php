<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RecurringInvoice extends Model
{
    protected $fillable = [
        'user_id', 'client_id', 'frequency', 'start_date', 'next_generation_date',
        'last_generated_at', 'stop_after', 'occurrences', 'status', 'subtotal',
        'tax', 'tax_rate', 'promo_code', 'discount_amount', 'total',
        'currency_code', 'currency_symbol', 'notes'
    ];

    protected $casts = [
        'start_date' => 'date',
        'next_generation_date' => 'date',
        'last_generated_at' => 'datetime',
    ];

    public function user() {
        return $this->belongsTo(User::class);
    }

    public function client() {
        return $this->belongsTo(Client::class);
    }

    public function items() {
        return $this->hasMany(RecurringInvoiceItem::class);
    }

    public function generatedInvoices() {
        return $this->hasMany(Invoice::class, 'recurring_invoice_id');
    }
}
