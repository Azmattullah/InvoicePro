<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InvoicePaymentLog extends Model
{
    protected $fillable = [
        'invoice_id', 'gateway_type', 'amount', 'reference', 'proof_file', 'status', 'notes'
    ];

    public function invoice()
    {
        return $this->belongsTo(Invoice::class);
    }
}
