<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('classrooms', function (Blueprint $table) {
            // Wali Kelas (Bisa null dulu jika belum ditentukan)
            $table->foreignId('teacher_id')
                ->nullable()
                ->after('major')
                ->constrained('users')
                ->nullOnDelete();

            // Ketua Kelas (Wajib Null saat create, diisi setelah ada siswa)
            $table->foreignId('president_id')
                ->nullable()
                ->after('teacher_id')
                ->constrained('users')
                ->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('classrooms', function (Blueprint $table) {
            $table->dropForeign(['teacher_id']);
            $table->dropForeign(['president_id']);
            $table->dropColumn(['teacher_id', 'president_id']);
        });
    }
};
