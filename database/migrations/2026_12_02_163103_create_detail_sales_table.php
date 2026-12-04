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
        Schema::create('detail_sales', function (Blueprint $table) {
            $table->id();
            $table->unsignedInteger('quantity');
            $table->decimal('unit_price', total: 10, places: 2);
            $table->decimal('discount', total: 10, places: 2)->default(0.00);
            $table->decimal('sub_total', total: 10, places: 2);
            $table->decimal('cost_unit', total: 10, places: 2); // congelar lo que costo el producto en el momento de la venta, para la utilidad

            $table->foreignId('sale_id')->constrained()
                ->cascadeOnDelete()->cascadeOnUpdate();

            $table->foreignId('product_id')->constrained()
                ->cascadeOnUpdate()->restrictOnDelete();

            $table->index('sale_id');
            $table->index('product_id');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('detail_sales');
    }
};
