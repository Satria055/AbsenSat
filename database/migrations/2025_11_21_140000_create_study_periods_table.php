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
        Schema::create('study_periods', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // Contoh: "Jam Ke-1", "Istirahat 1"
            $table->time('start_time');
            $table->time('end_time');
            $table->boolean('is_break')->default(false); // Apakah ini jam istirahat?
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('study_periods');
    }
};
