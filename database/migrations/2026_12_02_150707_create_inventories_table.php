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
        Schema::create('inventories', function (Blueprint $table) {
            $table->id();
            $table->unsignedInteger('stock');
            $table->unsignedInteger('stock_min');
            $table->unsignedInteger('stock_max');
            $table->string('location', length: 200)->nullable();

            $table->foreignId('product_id')->constrained()
                ->cascadeOnUpdate()->restrictOnDelete();

            $table->index('product_id');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('inventories');
    }
};
