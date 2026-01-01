<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('classrooms', function (Blueprint $table) {
            $table->id();
            $table->string('name', 50); // Contoh: "XII RPL 1"
            $table->string('level', 10); // Contoh: "12" atau "XII"
            $table->string('major', 50)->nullable(); // Jurusan, Contoh: "RPL"
            // Wali Kelas akan kita relasikan nanti setelah tabel Users/Guru siap
            // $table->foreignId('teacher_id')->nullable()->constrained('users'); 
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('classrooms');
    }
};