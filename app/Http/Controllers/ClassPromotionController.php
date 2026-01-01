<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Classroom;
use Illuminate\Http\Request;

class ClassPromotionController extends Controller
{
    public function index(Request $request)
    {
        // Ambil data untuk dropdown
        $classrooms = Classroom::orderBy('level')->orderBy('name')->get();
        
        $students = collect(); // Kosong default
        $sourceClass = null;

        // Jika user sudah memilih 'Kelas Asal'
        if ($request->filled('source_class_id')) {
            $sourceClass = Classroom::find($request->source_class_id);
            
            // Ambil siswa di kelas tersebut
            $students = User::role('siswa')
                        ->where('classroom_id', $request->source_class_id)
                        ->where('is_active', true) // Hanya yang aktif
                        ->orderBy('name')
                        ->get();
        }

        return view('promotions.index', compact('classrooms', 'students', 'sourceClass'));
    }

    public function process(Request $request)
    {
        $request->validate([
            'student_ids'     => 'required|array',
            'student_ids.*'   => 'exists:users,id',
            'action_type'     => 'required|in:promote,graduate',
            'target_class_id' => 'required_if:action_type,promote',
        ]);

        $ids = $request->student_ids;
        $count = count($ids);

        if ($request->action_type == 'graduate') {
            // LOGIKA LULUS: Hapus kelas, set status non-aktif (atau biarkan aktif tapi tanpa kelas)
            User::whereIn('id', $ids)->update([
                'classroom_id' => null,
                'is_active'    => false, // Nonaktifkan akun agar tidak bisa absen lagi
            ]);
            
            $msg = "$count Siswa berhasil diluluskan (Data dinonaktifkan).";
        
        } else {
            // LOGIKA NAIK KELAS: Pindah ke kelas baru
            $targetClass = Classroom::find($request->target_class_id);
            
            User::whereIn('id', $ids)->update([
                'classroom_id' => $targetClass->id
            ]);

            $msg = "$count Siswa berhasil dipindahkan ke kelas $targetClass->level $targetClass->name.";
        }

        return redirect()->route('admin.promotions.index')->with('success', $msg);
    }
}