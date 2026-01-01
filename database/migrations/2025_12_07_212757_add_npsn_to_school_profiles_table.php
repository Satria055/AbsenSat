<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('school_profiles', function (Blueprint $table) {
            // Menambahkan kolom npsn setelah kolom name
            // Kita set nullable() agar tidak error pada data lama yang kosong
            $table->string('npsn')->nullable()->after('name');
        });
    }

    public function down()
    {
        Schema::table('school_profiles', function (Blueprint $table) {
            // Hapus kolom jika rollback
            $table->dropColumn('npsn');
        });
    }
};
