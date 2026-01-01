<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CalendarEvent extends Model
{
    // TAMBAHKAN BARIS INI (PENTING!)
    // Ini mengizinkan controller untuk menyimpan data ke semua kolom
    protected $guarded = ['id'];
    
    // Pastikan tanggal dibaca sebagai objek Carbon (Opsional tapi bagus)
    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'is_holiday' => 'boolean',
    ];
}