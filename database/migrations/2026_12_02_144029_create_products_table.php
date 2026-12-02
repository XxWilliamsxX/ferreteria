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
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('code', length: 15)->unique();
            $table->string('name', length: 80)->unique();
            $table->text('description')->nullable();
            $table->string('measure', length: 80)->unique(); #medida del producto ejm: 1, 2.5, 1/2
            $table->decimal('selling_price', total: 10, places: 2);
            $table->enum('status', ['active', 'inactive'])->default('active');

            $table->foreignId('category_id')->constrained()
                ->cascadeOnDelete()->cascadeOnUpdate();
            
            $table->foreignId('brand_id')->constrained()
                ->cascadeOnDelete()->cascadeOnUpdate();
            
            $table->foreignId('unit_measurement_id')->constrained()
                ->cascadeOnDelete()->cascadeOnUpdate();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
