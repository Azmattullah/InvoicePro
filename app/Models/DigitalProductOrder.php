<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DigitalProductOrder extends Model
{
    protected $fillable = [
        'product_id',
        'user_id',
        'client_id',
        'customer_name',
        'customer_email',
        'amount',
        'currency',
        'status',
        'payment_method',
        'payment_id',
        'gateway_id',
        'order_hash'
    ];

    public function product()
    {
        return $this->belongsTo(DigitalProduct::class, 'product_id');
    }

    public function vendor()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function client()
    {
        return $this->belongsTo(Client::class);
    }
}
