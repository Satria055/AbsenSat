<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('subject_user', function (Blueprint $table) {
            // Relasi ke Subjects
            $table->foreignId('subject_id')->constrained()->cascadeOnDelete();
            
            // Relasi ke Users (Guru)
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            
            // Composite Primary Key (Mencegah duplikasi data ganda)
            $table->primary(['subject_id', 'user_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('subject_user');
    }
};
