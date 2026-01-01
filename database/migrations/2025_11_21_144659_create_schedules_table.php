<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('schedules', function (Blueprint $table) {
            $table->id();
            
            // 1. Relasi ke Master Data
            $table->foreignId('academic_year_id')->constrained()->cascadeOnDelete();
            $table->foreignId('classroom_id')->constrained()->cascadeOnDelete();
            $table->foreignId('subject_id')->constrained()->cascadeOnDelete();
            
            // Relasi ke Guru (User)
            // Kita namakan user_id, tapi nanti di Model kita relasikan sebagai 'teacher'
            $table->foreignId('user_id')->constrained()->cascadeOnDelete(); 
            
            // Relasi ke Jam Pembelajaran (PENTING: Ini pengganti start_time/end_time manual)
            $table->foreignId('study_period_id')->constrained('study_periods')->cascadeOnDelete();

            // 2. Waktu (Hari)
            $table->enum('day_of_week', ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu']);
            
            // 3. Tambahan
            $table->string('description')->nullable(); // Catatan, misal: "Di Lab Komputer"
            $table->timestamps();

            // 4. VALIDASI ANTI-BENTROK (Unique Constraints)
            
            // Aturan A: Satu KELAS tidak boleh ada 2 mapel di Hari & Jam (Study Period) yang sama
            $table->unique(
                ['academic_year_id', 'day_of_week', 'study_period_id', 'classroom_id'], 
                'schedule_class_unique'
            );

            // Aturan B: Satu GURU tidak boleh mengajar di 2 tempat di Hari & Jam yang sama
            $table->unique(
                ['academic_year_id', 'day_of_week', 'study_period_id', 'user_id'], 
                'schedule_teacher_unique'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('schedules');
    }
};