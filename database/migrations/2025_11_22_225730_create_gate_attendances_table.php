<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('gate_attendances', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->date('date')->index(); // Index tanggal untuk rekap cepat
            
            $table->time('check_in_time')->nullable();
            $table->time('check_out_time')->nullable();
            
            // Status: 'Hadir', 'Terlambat', 'Izin', 'Sakit', 'Alpha'
            $table->string('status', 20)->nullable(); 
            
            // Simpan info perangkat scan (misal: "Gate 1", "Pos Satpam")
            $table->string('device_info')->nullable(); 
            
            $table->timestamps();

            // Constraint: Satu User hanya punya satu baris data per Tanggal
            $table->unique(['user_id', 'date']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('gate_attendances');
    }
};