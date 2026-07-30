<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class DigitalProduct extends Model
{
    protected $fillable = [
        'user_id',
        'title',
        'short_description',
        'description',
        'preview_image',
        'file_path',
        'price',
        'tax_rate',
        'discount_amount',
        'is_active',
        'slug'
    ];

    protected static function boot()
    {
        parent::boot();
        static::creating(function ($product) {
            $product->slug = Str::slug($product->title) . '-' . Str::random(5);
        });
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function orders()
    {
        return $this->hasMany(DigitalProductOrder::class, 'product_id');
    }
}
