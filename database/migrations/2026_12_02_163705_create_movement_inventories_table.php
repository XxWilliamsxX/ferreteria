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
                ->cascadeOnUpdate()->restrictOnDelete();

            $table->foreignId('adjustment_inventory_id')->nullable()->constrained()
                ->cascadeOnUpdate()->restrictOnDelete();

            $table->foreignId('buy_id')->nullable()->constrained()
                ->cascadeOnUpdate()->restrictOnDelete();

            $table->foreignId('user_id')->constrained()
                ->cascadeOnUpdate()->restrictOnDelete();

            $table->foreignId('sale_id')->nullable()->constrained()
                ->cascadeOnUpdate()->restrictOnDelete();

            $table->index('inventory_id');
            $table->index('adjustment_inventory_id');
            $table->index('buy_id');
            $table->index('user_id');
            $table->index('sale_id');
            $table->index('date');
            $table->index('type');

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
