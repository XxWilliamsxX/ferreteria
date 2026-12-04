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
        Schema::create('document_numbers', function (Blueprint $table) {
            $table->id();
            $table->string('number', length: 20);
            $table->morphs('document_numberable');

            $table->foreignId('type_document_id')->constrained()
                ->cascadeOnUpdate()->restrictOnDelete();

            $table->index('type_document_id');

            $table->unique(['number', 'document_numberable_type']);

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('document_numbers');
    }
};
