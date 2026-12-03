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
        Schema::create('movement_inventories', function (Blueprint $table) {
            $table->id();
            $table->enum('type', ['inflow', 'outflow']);
            $table->enum('reason', ['buy', 'sale', 'return_customer', 'return_supplier', 'annulment', 'adjustment', 'other']);
            $table->unsignedInteger('quantity');
            $table->decimal('cost_price', total: 10, places: 2)->nullable(); // nulo en salidas
            $table->date('date');

            $table->foreignId('inventory_id')->constrained()
                ->cascadeOnDelete()->cascadeOnUpdate();

            $table->foreignId('adjustment_inventory_id')->constrained()
                ->cascadeOnDelete()->cascadeOnUpdate();

            $table->foreignId('buy_id')->constrained()
                ->cascadeOnDelete()->cascadeOnUpdate();

            $table->foreignId('user_id')->constrained()
                ->cascadeOnDelete()->cascadeOnUpdate();

            $table->foreignId('sale_id')->constrained()
                ->cascadeOnDelete()->cascadeOnUpdate();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('movement_inventories');
    }
};
