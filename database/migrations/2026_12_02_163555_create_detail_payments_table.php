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
        Schema::create('detail_payments', function (Blueprint $table) {
            $table->id();
            $table->decimal('amount', total: 10, places: 2);

            $table->foreignId('payment_method_id')->constrained()
                ->cascadeOnUpdate()->restrictOnDelete();

            $table->foreignId('sale_id')->constrained()
                ->cascadeOnDelete()->cascadeOnUpdate();

            $table->foreignId('movement_casing_id')->nullable()->constrained()
                ->cascadeOnUpdate()->nullOnDelete();

            $table->unique('movement_casing_id');
            $table->index('payment_method_id');
            $table->index('sale_id');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('detail_payments');
    }
};
