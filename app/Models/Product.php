<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = ['user_id', 'name', 'price', 'stock', 'new_stock', 'stock_alert'];

    protected static function booted()
    {
        static::creating(function ($product) {
            if (!isset($product->new_stock)) {
                $product->new_stock = $product->stock;
            }
        });
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
