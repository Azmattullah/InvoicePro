<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        \App\Models\Addon::updateOrCreate(
            ['name' => 'CurrencyLangueage'],
            [
                'version' => '1.0.0',
                'description' => 'Multi-currency support, Dynamic translations (EN, ES, FR, PT), and Dark/Light mode.',
                'path' => 'app/Modules/CurrencyLangueage',
                'is_active' => true,
            ]
        );
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        \App\Models\Addon::where('name', 'CurrencyLangueage')->delete();
    }
};
