<?php

namespace App\Imports;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;

class TeachersImport implements ToModel, WithHeadingRow, WithValidation
{
    public function model(array $row)
    {
        $nip = $row['nip'];
        
        // Buat User Guru
        $user = User::create([
            'name'      => $row['nama_lengkap'],
            'username'  => $nip,      // Login pakai NIP
            'nip'       => $nip,
            'email'     => $row['email'] ?? null,
            'phone'     => $row['no_hp'] ?? null,
            'gender'    => strtoupper($row['lp']), // L atau P
            'password'  => Hash::make($nip),       // Password default = NIP
            'is_active' => true,
        ]);

        // Assign Role Guru
        $user->assignRole('guru');

        return $user;
    }

    public function rules(): array
    {
        return [
            'nip'           => 'required|unique:users,nip', // NIP tidak boleh kembar
            'nama_lengkap'  => 'required',
            'lp'            => 'required|in:L,P,l,p',
        ];
    }
}