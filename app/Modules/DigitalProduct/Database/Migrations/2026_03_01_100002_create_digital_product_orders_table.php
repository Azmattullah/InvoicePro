<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('digital_product_orders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained('digital_products')->onDelete('cascade');
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade'); // Vendor
            $table->foreignId('client_id')->nullable()->constrained('clients')->onDelete('set null');
            $table->string('customer_name');
            $table->string('customer_email');
            $table->decimal('amount', 15, 2);
            $table->string('currency', 10)->default('USD');
            $table->string('status')->default('pending'); // pending, paid, cancelled
            $table->string('payment_method')->nullable();
            $table->string('payment_id')->nullable();
            $table->string('order_hash')->unique();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('digital_product_orders');
    }
};
