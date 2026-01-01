<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Schedule extends Model
{
    // Menggunakan guarded agar lebih fleksibel, id tidak boleh diisi manual
    use SoftDeletes;
    protected $guarded = ['id'];

    // Relasi ke Tahun Ajaran
    public function academicYear()
    {
        return $this->belongsTo(AcademicYear::class);
    }

    // Relasi ke Kelas
    public function classroom()
    {
        return $this->belongsTo(Classroom::class);
    }

    // Relasi ke Mapel
    public function subject()
    {
        return $this->belongsTo(Subject::class);
    }

    // Relasi ke Guru (User)
    public function teacher()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    // Relasi ke Jam Pembelajaran (PENTING: Struktur Baru)
    public function studyPeriod()
    {
        return $this->belongsTo(StudyPeriod::class);
    }
}