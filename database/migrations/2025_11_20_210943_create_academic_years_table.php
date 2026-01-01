<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('academic_years', function (Blueprint $table) {
            $table->id();
            $table->string('name', 20); // Contoh: "2025/2026"
            $table->enum('semester', ['odd', 'even']); // [cite: 57] Ganjil/Genap
            $table->date('start_date')->nullable(); // Untuk validasi rentang waktu
            $table->date('end_date')->nullable();
            $table->boolean('is_active')->default(false); // [cite: 56] Status Aktif/Nonaktif
            $table->timestamps();
            
            // Mencegah duplikasi nama tahun & semester yang sama
            $table->unique(['name', 'semester']); 
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('academic_years');
    }
};