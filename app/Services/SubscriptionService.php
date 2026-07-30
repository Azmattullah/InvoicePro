<?php

namespace App\Services;

class SubscriptionService
{
    public function calculateEndDate($start, $duration)
    {
        return $duration === 'monthly'
            ? $start->addMonth()
            : $start->addYear();
    }
}

