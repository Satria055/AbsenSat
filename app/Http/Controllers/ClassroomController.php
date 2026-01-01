<?php

namespace App\Http\Controllers;

use App\Models\Classroom;
use App\Http\Requests\StoreClassroomRequest;
use App\Http\Requests\UpdateClassroomRequest;
use App\Models\User;
use Illuminate\Http\Request;

class ClassroomController extends Controller
{
    public function index()
    {
        // [LOGIKA BARU] Pengecekan Role
        $user = auth()->user();

        if ($user->hasRole('guru')) {
            // Jika Guru, cari kelas perwaliannya
            $myClass = Classroom::where('teacher_id', $user->id)->first();
            
            if ($myClass) {
                // Redirect langsung ke halaman detail kelasnya
                return redirect()->route('admin.classrooms.show', $myClass->id);
            } else {
                // Jika guru tapi tidak punya kelas
                return back()->with('error', 'Anda tidak terdaftar sebagai Wali Kelas.');
            }
        }

        // Jika Admin, tampilkan semua daftar kelas
        $classrooms = Classroom::orderBy('level')->orderBy('name')->get();
        return view('classrooms.index', compact('classrooms'));
    }

    public function create()
    {
        // Hanya Admin yang boleh buat kelas baru
        if (!auth()->user()->hasRole('admin')) abort(403);

        $teachers = User::role('guru')->orderBy('name')->get();
        return view('classrooms.create', compact('teachers'));
    }

    public function store(StoreClassroomRequest $request)
    {
        if (!auth()->user()->hasRole('admin')) abort(403);

        Classroom::create($request->validated());
        return redirect()->route('admin.classrooms.index')->with('success', 'Kelas berhasil ditambahkan');
    }

    public function show(Classroom $classroom)
    {
        // [KEAMANAN] Jika Guru akses kelas orang lain -> Tolak
        $user = auth()->user();
        if ($user->hasRole('guru') && $classroom->teacher_id != $user->id) {
            abort(403, 'Anda tidak memiliki akses ke kelas ini.');
        }

        $classroom->load([
            'homeroomTeacher', 
            'classPresident', 
            'students' => function($q) {
                $q->orderBy('name');
            },
            'pickets.student',
            'schedules.subject',
            'schedules.teacher',
            'schedules.studyPeriod'
        ]);

        $pickets = $classroom->pickets->groupBy('day_of_week');
        $schedules = $classroom->schedules->sortBy('studyPeriod.start_time')->groupBy('day_of_week');
        $days = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];

        // Kirim list siswa juga untuk modal tambah piket
        $students = $classroom->students()->orderBy('name')->get();

        return view('classrooms.show', compact('classroom', 'pickets', 'schedules', 'days', 'students'));
    }

    public function edit(Classroom $classroom)
    {
        // [KEAMANAN] Guru hanya boleh edit kelas sendiri
        $user = auth()->user();
        if ($user->hasRole('guru') && $classroom->teacher_id != $user->id) {
            abort(403);
        }

        $teachers = User::role('guru')->orderBy('name')->get(); 
        $students = $classroom->students()->orderBy('name')->get();

        return view('classrooms.edit', compact('classroom', 'teachers', 'students'));
    }

    public function update(UpdateClassroomRequest $request, Classroom $classroom)
    {
        $user = auth()->user();

        // Data yang akan diupdate
        $data = $request->validated();

        // [LOGIKA PROTEKSI]
        // Jika yang edit adalah Guru (Wali Kelas), kita HAPUS data sensitif dari request
        // Guru TIDAK BOLEH ganti Nama Kelas, Tingkat, atau Wali Kelasnya sendiri.
        // Guru HANYA BOLEH ganti Ketua Kelas (class_president_id) atau Deskripsi.
        if ($user->hasRole('guru')) {
            unset($data['name']);
            unset($data['level']);
            unset($data['academic_year_id']);
            unset($data['teacher_id']); // Guru tidak bisa mengoper jabatan ke orang lain
        }

        $classroom->update($data);

        // Redirect balik ke SHOW (Detail) agar guru tetap di halaman kerjanya
        return redirect()->route('admin.classrooms.show', $classroom->id)
            ->with('success', 'Data kelas berhasil diperbarui');
    }

    public function destroy(Classroom $classroom)
    {
        // Hanya Admin yang boleh hapus kelas
        if (!auth()->user()->hasRole('admin')) abort(403);

        try {
            $classroom->delete();
            return redirect()->route('admin.classrooms.index')->with('success', 'Kelas berhasil dihapus');
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal menghapus: Kelas ini sedang digunakan oleh Siswa atau Jadwal.');
        }
    }
}