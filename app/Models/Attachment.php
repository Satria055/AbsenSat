<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Attachment extends Model
{
    protected $guarded = ['id'];

    // Relasi Polymorphic ke Parent (User)
    public function model()
    {
        return $this->morphTo();
    }
}