<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('attachments', function (Blueprint $table) {
            $table->id();
            
            // Polymorphic Columns (model_type & model_id)
            // Ini akan menyimpan "App\Models\User" dan ID User-nya
            $table->morphs('model'); 
            
            $table->string('file_type', 50); // Jenis: 'KTP', 'Ijazah', 'KK', 'Akta'
            $table->string('file_name');     // Nama asli file
            $table->string('file_path');     // Path di storage
            $table->string('mime_type')->nullable(); // jpg, pdf, dll
            $table->text('description')->nullable();
            
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('attachments');
    }
};