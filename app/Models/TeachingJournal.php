<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TeachingJournal extends Model
{
    protected $guarded = ['id'];

    // Relasi ke Jadwal
    public function schedule() {
        return $this->belongsTo(Schedule::class)->withTrashed();
    }

    public function classroom() {
        return $this->belongsTo(Classroom::class);
    }

    public function subject() {
        return $this->belongsTo(Subject::class);
    }

    public function teacher() {
        return $this->belongsTo(User::class, 'teacher_id');
    }

    // Relasi ke Detail Absensi Siswa
    public function attendances() {
        return $this->hasMany(ClassAttendance::class, 'journal_id');
    }
    public function countStatus($status) {
        return $this->attendances->where('status', $status)->count();
    }
}