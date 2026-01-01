<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SchoolProfile extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'npsn',
        'address',
        'phone',
        'email',
        'website',
        'logo',
        'headmaster_name',
        'headmaster_nip',
        'latitude', 'longitude', 'radius_meter',
    ];
}