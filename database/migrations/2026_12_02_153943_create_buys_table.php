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
        Schema::create('buys', function (Blueprint $table) {
            $table->id();
            $table->string('n_document', length: 25);
            $table->date('date');
            $table->decimal('total', total: 10, places: 2);
            $table->enum('status', ['pending', 'completed', 'cancelled'])->default('completed');

            $table->foreignId('provider_id')->constrained()
                ->cascadeOnUpdate()->restrictOnDelete();

            $table->foreignId('user_id')->constrained()
                ->cascadeOnUpdate()->restrictOnDelete();

            $table->index('user_id');
            $table->index('date');
            $table->index('status');

            $table->unique(['provider_id', 'n_document']);

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('buys');
    }
};
