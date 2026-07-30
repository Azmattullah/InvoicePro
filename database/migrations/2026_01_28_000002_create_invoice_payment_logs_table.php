<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('invoice_payment_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('invoice_id')->constrained()->onDelete('cascade');
            $table->string('gateway_type');
            $table->decimal('amount', 10, 2);
            $table->string('reference')->nullable();
            $table->string('proof_file')->nullable(); // Screenshot / PDF path
            $table->string('status')->default('pending'); // pending, submitted, failed
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('invoice_payment_logs');
    }
};
