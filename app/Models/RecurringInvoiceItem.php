<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RecurringInvoiceItem extends Model
{
    protected $fillable = [
        'recurring_invoice_id', 'product_id', 'item_name', 'quantity', 'unit_price', 'total_price'
    ];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function recurringInvoice() {
        return $this->belongsTo(RecurringInvoice::class);
    }
}
