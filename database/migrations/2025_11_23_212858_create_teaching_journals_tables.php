<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. TABEL JURNAL MENGAJAR (Header)
        Schema::create('teaching_journals', function (Blueprint $table) {
            $table->id();
            
            // Relasi ke Jadwal (agar tahu ini mapel apa & kelas mana)
            // Kita pakai nullable() jaga-jaga jika jadwal dihapus/berubah, log tetap ada
            $table->foreignId('schedule_id')->nullable()->constrained()->nullOnDelete();
            
            $table->foreignId('teacher_id')->constrained('users'); // Guru yang mengajar (bisa guru pengganti)
            $table->foreignId('classroom_id')->constrained();      // Kelas
            $table->foreignId('subject_id')->constrained();        // Mapel
            
            $table->date('date');           // Tanggal Mengajar
            $table->time('start_time');     // Jam Mulai Realisasi
            
            $table->string('topic')->nullable();       // Materi / Bahasan
            $table->text('notes')->nullable();         // Catatan Jurnal
            $table->string('photo_path')->nullable();  // Foto Kegiatan Belajar
            
            $table->timestamps();
        });

        // 2. TABEL ABSENSI SISWA PER MAPEL (Detail)
        Schema::create('class_attendances', function (Blueprint $table) {
            $table->id();
            
            // Terikat ke Jurnal di atas
            $table->foreignId('journal_id')->constrained('teaching_journals')->cascadeOnDelete();
            
            $table->foreignId('student_id')->constrained('users');
            
            // Status: H=Hadir, S=Sakit, I=Izin, A=Alpha, D=Dispensasi
            $table->enum('status', ['H', 'S', 'I', 'A', 'D'])->default('H');
            
            $table->string('note')->nullable(); // Catatan khusus per siswa (misal: Tidur di kelas)
            
            $table->timestamps();
            
            // Mencegah duplikasi absen siswa di jurnal yang sama
            $table->unique(['journal_id', 'student_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('class_attendances');
        Schema::dropIfExists('teaching_journals');
    }
};