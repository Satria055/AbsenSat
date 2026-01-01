<?php

namespace App\Http\Controllers;

use App\Models\ClassPicket;
use Illuminate\Http\Request;

class ClassPicketController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'classroom_id' => 'required|exists:classrooms,id',
            'user_id'      => 'required|exists:users,id', // ID Siswa
            'day_of_week'  => 'required|in:Senin,Selasa,Rabu,Kamis,Jumat,Sabtu',
        ]);

        // Cek Duplikasi Manual agar pesan error lebih ramah (daripada error SQL)
        $exists = ClassPicket::where('classroom_id', $request->classroom_id)
            ->where('user_id', $request->user_id)
            ->where('day_of_week', $request->day_of_week)
            ->exists();

        if ($exists) {
            return back()->with('error', 'Siswa tersebut sudah terjadwal piket pada hari yang dipilih.');
        }

        ClassPicket::create([
            'classroom_id' => $request->classroom_id,
            'user_id'      => $request->user_id,
            'day_of_week'  => $request->day_of_week,
        ]);

        return back()->with('success', 'Petugas piket berhasil ditambahkan.');
    }

    public function destroy($id)
    {
        $picket = ClassPicket::findOrFail($id);
        $picket->delete();

        return back()->with('success', 'Petugas piket berhasil dihapus.');
    }
}