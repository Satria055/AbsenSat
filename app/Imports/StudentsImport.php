<?php

namespace App\Imports;

use App\Models\User;
use App\Models\Classroom;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;

class StudentsImport implements ToModel, WithHeadingRow, WithValidation
{
    public function model(array $row)
    {
        // 1. Validasi Data Kelas agar tidak Null/Kosong
        if (!isset($row['tingkat']) || !isset($row['kelas'])) {
             throw new \Exception("Kolom 'tingkat' atau 'kelas' kosong di Excel pada baris data: " . $row['nama_lengkap']);
        }

        // 2. Cari ID Kelas (Normalisasi data: trim spasi & uppercase)
        // Contoh: Input " 7 " jadi "7", input " a " jadi "A"
        $level = trim($row['tingkat']); 
        $name  = trim($row['kelas']);   

        $classroom = Classroom::where('level', $level)
                              ->where('name', $name)
                              ->first();

        // [FIX] Jika Kelas Tidak Ketemu, BATALKAN IMPORT dan BERITAHU USER
        if (!$classroom) {
            throw new \Exception("Data Kelas tidak ditemukan di database: Tingkat '{$level}' & Nama '{$name}'. Pastikan penulisan sama persis dengan Data Master Kelas.");
        }

        // 3. Generate QR Token Unik
        $nis = $row['nis'];
        $token = 'S-' . $nis . '-' . strtoupper(Str::random(6));

        // 4. Create User
        $user = User::create([
            'name'          => $row['nama_lengkap'],
            'username'      => $nis,
            'nis'           => $nis,
            'email'         => $row['email'] ?? null,
            'phone'         => $row['no_hp'] ?? null,
            'gender'        => strtoupper($row['lp']),
            'classroom_id'  => $classroom->id, // Pasti ada karena sudah dicek di atas
            'password'      => Hash::make($nis),
            'is_active'     => true,
            'qr_token'      => $token,
        ]);

        $user->assignRole('siswa');

        return $user;
    }

    // Validasi agar Excel tidak error jika data kosong/duplikat
    public function rules(): array
    {
        return [
            'nis'           => 'required|unique:users,nis',
            'nama_lengkap'  => 'required',
            'tingkat'       => 'required',
            'kelas'         => 'required',
            'lp'            => 'required|in:L,P,l,p',
        ];
    }
}