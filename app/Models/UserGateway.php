<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserGateway extends Model
{
    protected $fillable = [
        'user_id', 'name', 'type', 'credentials', 'min_amount', 'max_amount', 'currency', 'is_active'
    ];

    protected $casts = [
        'credentials' => 'encrypted:json',
        'is_active' => 'boolean',
        'min_amount' => 'decimal:2',
        'max_amount' => 'decimal:2',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
