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
        // unidades de media ejm: kg, galon, mm
        Schema::create('unit_measurements', function (Blueprint $table) {
            $table->id();
            $table->string('name', length: 60)->unique();
            $table->string('abbreviation', length: 15)->unique();
            $table->boolean('is_decimal')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('unit_measurements');
    }
};
