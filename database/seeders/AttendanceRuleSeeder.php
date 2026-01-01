<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\AttendanceRule;

class AttendanceRuleSeeder extends Seeder
{
    public function run(): void
    {
        $days = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat'];

        foreach ($days as $day) {
            AttendanceRule::updateOrCreate(
                ['type' => 'siswa', 'day_of_week' => $day],
                [
                    'check_in_start'  => '06:00:00',
                    'late_limit'      => '07:00:00', // Lewat jam ini = Terlambat
                    'check_in_end'    => '07:30:00', // Lewat jam ini = Gerbang Tutup (Alpha/Izin)
                    
                    'check_out_start' => '14:00:00', // Jam pulang sekolah
                    'check_out_end'   => '17:00:00',
                ]
            );
        }
        
        // Khusus Jumat Pulang Lebih Awal (Contoh)
        AttendanceRule::where('day_of_week', 'Jumat')->update([
            'check_out_start' => '11:00:00',
        ]);
    }
}