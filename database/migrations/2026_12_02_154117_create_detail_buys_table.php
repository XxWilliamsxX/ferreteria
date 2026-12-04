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
        Schema::create('detail_buys', function (Blueprint $table) {
            $table->id();
            $table->unsignedInteger('quantity');
            $table->decimal('unit_price', total: 10, places: 2);
            $table->decimal('sub_total', total: 10, places: 2);

            $table->foreignId('product_id')->constrained()
                ->cascadeOnUpdate()->restrictOnDelete();

            $table->foreignId('buy_id')->constrained()
                ->cascadeOnDelete()->cascadeOnUpdate();

            $table->index('product_id');
            $table->index('buy_id');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('detail_buys');
    }
};
