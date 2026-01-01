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
        Schema::create('teacher_permissions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete(); // Guru
            
            $table->date('date');
            $table->enum('reason', ['S', 'I', 'D']); // S=Sakit, I=Izin Pribadi, D=Dinas Luar
            
            $table->text('description')->nullable(); // Keterangan
            $table->text('note_for_substitute')->nullable(); // Tugas untuk kelas (Penting!)
            
            $table->string('evidence_path')->nullable(); // Foto Surat
            
            $table->enum('status', ['pending', 'approved', 'rejected'])->default('pending');
            $table->foreignId('approved_by')->nullable()->constrained('users'); // Siapa yang ACC
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('teacher_permissions');
    }
};
