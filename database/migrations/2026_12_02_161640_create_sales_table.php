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
        Schema::create('sales', function (Blueprint $table) {
            $table->id();
            $table->string('serie', length: 20)->nullable();
            $table->string('number', length: 25)->nullable();
            $table->date('date');
            $table->decimal('discount', total: 10, places: 2);
            $table->decimal('total', total: 10, places: 2);
            $table->enum('status', ['active', 'cancelled'])->default('active');
            $table->string('reason_discount')->nullable()->default('Sin descuento');
            $table->string('path')->nullable();

            $table->foreignId('user_id')->constrained()
                ->cascadeOnUpdate()->restrictOnDelete();

            $table->foreignId('casing_id')->constrained()
                ->cascadeOnUpdate()->restrictOnDelete();

            $table->foreignId('customer_id')->constrained()
                ->cascadeOnUpdate()->restrictOnDelete();

            $table->foreignId('voucher_id')->constrained()
                ->cascadeOnUpdate()->restrictOnDelete();

            $table->index('user_id');
            $table->index('casing_id');
            $table->index('customer_id');
            $table->index('voucher_id');
            $table->index('date');
            $table->index('status');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sales');
    }
};
