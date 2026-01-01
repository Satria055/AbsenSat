<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ClassAttendance extends Model
{
    protected $guarded = ['id'];

    // Relasi ke Siswa
    public function student() {
        return $this->belongsTo(User::class, 'student_id');
    }

    // [FIX] Relasi ke Jurnal (Ini yang menyebabkan error)
    public function journal() {
        return $this->belongsTo(TeachingJournal::class);
    }
}