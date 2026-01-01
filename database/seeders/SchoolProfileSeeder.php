<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\SchoolProfile;

class SchoolProfileSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        SchoolProfile::create([
            'name' => 'SMK TEKNOLOGI MASA DEPAN',
            'address' => 'Jl. Teknologi No. 1, Jakarta Selatan',
            'phone' => '(021) 555-1234',
            'email' => 'info@smkteknologi.sch.id',
            'website' => 'www.smkteknologi.sch.id',
            'headmaster_name' => 'Dr. Budi Santoso, M.Pd',
            'headmaster_nip' => '19800101 200001 1 001',
        ]);
    }
}
