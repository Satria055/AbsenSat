<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Tambah kolom upload Modul Ajar di Jurnal
        Schema::table('teaching_journals', function (Blueprint $table) {
            $table->string('teaching_module_path')->nullable()->after('photo_path'); 
        });

        // 2. Tambah kolom upload Surat Izin di Detail Absensi
        Schema::table('class_attendances', function (Blueprint $table) {
            $table->string('evidence_path')->nullable()->after('note'); 
        });
    }

    public function down(): void
    {
        Schema::table('teaching_journals', function (Blueprint $table) {
            $table->dropColumn('teaching_module_path');
        });
        Schema::table('class_attendances', function (Blueprint $table) {
            $table->dropColumn('evidence_path');
        });
    }
};
