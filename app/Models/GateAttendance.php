<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GateAttendance extends Model
{
    protected $fillable = [
        'user_id', 'date', 'check_in_time', 'check_out_time', 
        'status', 'device_info',
        'photo_path', 'coordinates',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}