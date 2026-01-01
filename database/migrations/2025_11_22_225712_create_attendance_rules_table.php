<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('attendance_rules', function (Blueprint $table) {
            $table->id();
            $table->string('type', 20)->default('siswa'); // 'siswa', 'guru', 'karyawan'
            $table->string('day_of_week', 10); // Senin, Selasa, ...
            
            // Aturan Waktu
            $table->time('check_in_start');  // Mulai buka absen masuk (misal 06:00)
            $table->time('check_in_end');    // Tutup absen masuk (misal 07:30)
            $table->time('late_limit');      // Batas toleransi terlambat (misal 07:00)
            
            $table->time('check_out_start'); // Mulai buka absen pulang
            $table->time('check_out_end');   // Tutup absen pulang
            
            $table->timestamps();

            // Mencegah duplikasi aturan untuk tipe & hari yang sama
            $table->unique(['type', 'day_of_week']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('attendance_rules');
    }
};