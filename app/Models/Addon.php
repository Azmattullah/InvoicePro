<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Addon extends Model
{
    protected $fillable = [
        'name',
        'version',
        'description',
        'is_active',
        'path'
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];
}
