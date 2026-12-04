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
        Schema::create('casings', function (Blueprint $table) {
            $table->id();
            $table->date('opening_date');
            $table->decimal('opening_amount', total: 10, places: 2);
            $table->date('closing_date')->nullable();
            $table->decimal('closing_amount', total: 10, places: 2)->nullable();
            $table->enum('status', ['open', 'closed'])->default('open');

            $table->foreignId('user_id')->constrained()
                ->cascadeOnUpdate()->restrictOnDelete();

            $table->index('user_id');
            $table->index('status');
            $table->index('opening_date');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('casings');
    }
};
