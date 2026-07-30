<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Subscription extends Model
{
    protected $fillable = [
        'user_id','plan_id','start_date','end_date','status'
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
    ];

    public function plan() {
        return $this->belongsTo(SubscriptionPlan::class);
    }

    public function user() {
        return $this->belongsTo(User::class);
    }
}

