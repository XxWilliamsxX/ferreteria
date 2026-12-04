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
        Schema::create('movement_casings', function (Blueprint $table) {
            $table->id();
            $table->enum('type', ['inflow', 'outflow']);
            $table->enum('reason', ['sale', 'purchase', 'expense', 'withdrawal', 'adjustment', 'other']);
            $table->decimal('amount', total: 10, places: 2);
            $table->date('date');

            $table->foreignId('user_id')->constrained()
                ->cascadeOnUpdate()->restrictOnDelete();

            $table->foreignId('casing_id')->constrained()
                ->cascadeOnUpdate()->restrictOnDelete();

            $table->index('user_id');
            $table->index('casing_id');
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
        Schema::dropIfExists('movement_casings');
    }
};
