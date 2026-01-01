<?php

namespace App\Http\Controllers;

use App\Models\SchoolProfile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SchoolProfileController extends Controller
{
    // Menampilkan Halaman Pengaturan
    public function index()
    {
        // Ambil data sekolah pertama (karena hanya ada 1 baris)
        $school = SchoolProfile::first();
        
        return view('school_profile.index', compact('school'));
    }

    // Menyimpan Perubahan
    public function update(Request $request)
    {
        // Validasi Input
        $request->validate([
            'name'            => 'required|string|max:255',
            'npsn'            => 'nullable|numeric',
            'address'         => 'required|string',
            'phone'           => 'nullable|string|max:20',
            'email'           => 'nullable|email',
            'website'         => 'nullable|url',
            'headmaster_name' => 'nullable|string|max:255',
            'headmaster_nip'  => 'nullable|string|max:50',
            'logo'            => 'nullable|image|max:2048',
            'latitude'        => 'nullable|string',
            'longitude'       => 'nullable|string',
            'radius_meter'    => 'required|integer|min:10',
        ]);

        $school = SchoolProfile::first();

        // --- PERBAIKAN DI SINI ---
        // Kita harus membuang '_token', '_method', dan 'logo' dari array data
        $data = $request->except(['_token', '_method', 'logo']); 
        // -------------------------

        // Handle Upload Logo
        if ($request->hasFile('logo')) {
            if ($school->logo && Storage::disk('public')->exists($school->logo)) {
                Storage::disk('public')->delete($school->logo);
            }
            $data['logo'] = $request->file('logo')->store('school', 'public');
        }

        // Update Database
        $school->update($data);

        return back()->with('success', 'Profil Sekolah berhasil diperbarui.');
    }
}