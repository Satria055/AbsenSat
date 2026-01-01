<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Classroom extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'level', 'major', 'teacher_id', 'president_id'];

    // Relasi ke Siswa (Anggota Kelas)
    public function students()
    {
        return $this->hasMany(User::class, 'classroom_id');
    }

    // Relasi ke Wali Kelas (Guru)
    public function homeroomTeacher()
    {
        return $this->belongsTo(User::class, 'teacher_id');
    }

    // Relasi ke Ketua Kelas (Siswa)
    public function classPresident()
    {
        return $this->belongsTo(User::class, 'president_id');
    }

    // Relasi ke Jadwal Piket
    public function pickets()
    {
        return $this->hasMany(ClassPicket::class);
    }
    
    // Relasi ke Jadwal Pelajaran
    public function schedules()
    {
        return $this->hasMany(Schedule::class);
    }
}