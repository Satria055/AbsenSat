<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AttendanceRule extends Model
{
    protected $fillable = [
        'type', 'day_of_week', 
        'check_in_start', 'check_in_end', 'late_limit',
        'check_out_start', 'check_out_end'
    ];
}