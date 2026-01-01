<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Update Profil Sekolah (Titik Pusat)
        Schema::table('school_profiles', function (Blueprint $table) {
            $table->string('latitude')->nullable()->after('logo');
            $table->string('longitude')->nullable()->after('latitude');
            $table->integer('radius_meter')->default(50)->after('longitude');
        });

        // 2. Update Log Absensi (Bukti)
        Schema::table('gate_attendances', function (Blueprint $table) {
            $table->string('photo_path')->nullable()->after('device_info');
            $table->string('coordinates')->nullable()->after('photo_path'); // Format: "-6.xxx, 106.xxx"
        });
    }

    public function down(): void
    {
        Schema::table('school_profiles', function (Blueprint $table) {
            $table->dropColumn(['latitude', 'longitude', 'radius_meter']);
        });
        Schema::table('gate_attendances', function (Blueprint $table) {
            $table->dropColumn(['photo_path', 'coordinates']);
        });
    }
};