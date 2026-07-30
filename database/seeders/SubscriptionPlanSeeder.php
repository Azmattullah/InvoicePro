<?php

namespace Database\Seeders;

use App\Models\SubscriptionPlan;
use Illuminate\Database\Seeder;

class SubscriptionPlanSeeder extends Seeder
{
    public function run(): void
    {
        SubscriptionPlan::updateOrCreate(
            ['name' => 'Basic Monthly'],
            [
                'price' => 9.99,
                'duration' => 'monthly',
                'invoice_limit' => 50,
                'description' => 'Perfect for small businesses and freelancers.',
                'is_active' => 1
            ]
        );

        SubscriptionPlan::updateOrCreate(
            ['name' => 'Pro Yearly'],
            [
                'price' => 99.99,
                'duration' => 'yearly',
                'invoice_limit' => null,
                'description' => 'Unlimited invoices and priority support.',
                'is_active' => 1
            ]
        );
    }
}
