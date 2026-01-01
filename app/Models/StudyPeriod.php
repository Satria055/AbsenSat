<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StudyPeriod extends Model
{
    protected $fillable = ['name', 'start_time', 'end_time', 'is_break'];

    protected $casts = [
        'is_break' => 'boolean',
    ];
}