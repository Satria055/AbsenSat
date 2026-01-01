<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ClassPicket extends Model
{
    protected $fillable = ['classroom_id', 'user_id', 'day_of_week'];

    public function student()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}