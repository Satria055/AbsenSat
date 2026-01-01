<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('class_pickets', function (Blueprint $table) {
            $table->id();
            $table->foreignId('classroom_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete(); // Siswa
            $table->enum('day_of_week', ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu']);
            $table->timestamps();

            // Mencegah satu siswa piket 2 kali di hari yang sama (Opsional)
            $table->unique(['classroom_id', 'user_id', 'day_of_week'], 'unique_picket');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('class_pickets');
    }
};
