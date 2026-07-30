<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('invoices', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained();
            $table->foreignId('client_id')->constrained();
            $table->string('invoice_number',50)->unique();
            $table->date('invoice_date');
            $table->date('due_date');
            $table->decimal('subtotal',10,2);
            $table->decimal('tax',10,2)->default(0);
            $table->decimal('total',10,2);
            $table->enum('status',['pending','paid','overdue'])->default('pending')->index();
            $table->text('notes')->nullable();
            $table->timestamp('paid_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('invoices');
    }
};

