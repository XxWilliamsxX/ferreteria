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
        Schema::create('adjustment_inventories', function (Blueprint $table) {
            $table->id();
            $table->date('date');
            $table->enum('reason', ['initial_inventory', 'physical_count', 'decrease', 'break', 'other']);
            $table->text('observation')->nullable();

            $table->foreignId('user_id')->constrained()
                ->cascadeOnUpdate()->restrictOnDelete();

            $table->index('user_id');
            $table->index('date');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('adjustment_inventories');
    }
};
