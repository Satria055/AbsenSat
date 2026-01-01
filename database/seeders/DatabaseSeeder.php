<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Buat Role (Jika belum ada)
        // Gunakan firstOrCreate agar tidak error jika dijalankan ulang
        $roleAdmin = Role::firstOrCreate(['name' => 'admin']);
        $roleGuru = Role::firstOrCreate(['name' => 'guru']);
        $roleSiswa = Role::firstOrCreate(['name' => 'siswa']);

        // 2. Buat Akun Super Admin
        $admin = User::firstOrCreate(
            ['username' => 'admin'], // Cek berdasarkan username
            [
                'name' => 'Super Administrator',
                'email' => 'admin@sekolah.id',
                'password' => Hash::make('password'), // Password Default
                'is_active' => true,
            ]
        );
        
        // Assign Role Admin
        $admin->assignRole($roleAdmin);

        // 3. (Opsional) Dummy Guru
        $guru = User::firstOrCreate(
            ['username' => '198501012010011001'], // NIP Contoh
            [
                'name' => 'Budi Santoso, S.Kom',
                'nip' => '198501012010011001',
                'email' => 'guru@sekolah.id',
                'password' => Hash::make('123456'),
                'is_active' => true,
                'gender' => 'L',
            ]
        );
        $guru->assignRole($roleGuru);
        
        // Panggil Seeder Aturan Jam
        $this->call([
            AttendanceRuleSeeder::class,
            SchoolProfileSeeder::class,
        ]);

        $this->command->info('Seeder Berhasil! Login: admin / password');
    }
}