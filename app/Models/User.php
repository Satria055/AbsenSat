<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable, HasRoles;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'username', // Login pakai NIP/NIS
        'email',
        'password',
        'nip',
        'nis',
        'gender',
        'phone',
        'address',
        'avatar',
        'classroom_id',
        'is_active',
        'qr_token',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_active' => 'boolean',
        ];
    }
    // Relasi ke Kelas (Siswa memiliki satu kelas)
    public function classroom()
    {
        return $this->belongsTo(Classroom::class);
    }
    public function teachingSchedules(): HasMany
    {
        return $this->hasMany(Schedule::class, 'user_id');
    }
    // Relasi ke Absensi Gerbang
    public function gateAttendances()
    {
        return $this->hasMany(GateAttendance::class);
    }
    public function subjects(): BelongsToMany
    {
        return $this->belongsToMany(Subject::class, 'subject_user', 'user_id', 'subject_id');
    }
    public function attachments()
    {
        return $this->morphMany(Attachment::class, 'model');
    }
}
