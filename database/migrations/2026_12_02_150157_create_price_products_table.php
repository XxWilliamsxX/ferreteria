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
        Schema::create('price_products', function (Blueprint $table) {
            $table->id();
            $table->string('label', length: 80); // (MAYORISTA, DOCENA, etc.)
            $table->unsignedInteger('quantity_min');
            $table->decimal('price', total: 10, places: 2);

            $table->foreignId('product_id')->constrained()
                ->cascadeOnDelete()->cascadeOnUpdate();

            $table->unique(['product_id', 'label']);

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('price_products');
    }
};
