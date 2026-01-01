<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Classroom;
use App\Models\Attachment;
use App\Http\Requests\StoreStudentRequest;
use App\Http\Requests\UpdateStudentRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;

class StudentController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();
        $query = User::role('siswa')->with('classroom');
        $classrooms = collect(); // Default collection kosong

        // --- LOGIKA FILTER BERDASARKAN ROLE ---
        
        if ($user->hasRole('guru')) {
            // 1. Jika GURU: Cari kelas perwaliannya
            $myClassroom = Classroom::where('teacher_id', $user->id)->first();
            
            if ($myClassroom) {
                // Paksa filter ke kelas miliknya
                $query->where('classroom_id', $myClassroom->id);
                
                // Isi variabel filter hanya dengan kelas dia (agar radio button cuma muncul 1)
                $classrooms = collect([$myClassroom]); 
                
                // Inject request agar UI filter otomatis terpilih
                $request->merge(['classroom_id' => $myClassroom->id]);
            } else {
                // Jika Guru tapi bukan Wali Kelas: Jangan tampilkan apa-apa (atau tampilkan semua? biasanya kosong)
                $query->where('id', 0); // Hack agar hasil kosong
            }
        } else {
            // 2. Jika ADMIN: Bebas pilih filter
            if ($request->has('classroom_id') && $request->classroom_id != '') {
                $query->where('classroom_id', $request->classroom_id);
            }
            // Admin bisa melihat semua kelas di filter
            $classrooms = Classroom::orderBy('level')->orderBy('name')->get();
        }

        $students = $query->orderBy('name')->get(); // Ubah latest() jadi urut nama agar rapi

        return view('students.index', compact('students', 'classrooms'));
    }

    public function create()
    {
        $classrooms = Classroom::orderBy('level')->orderBy('name')->get();
        return view('students.create', compact('classrooms'));
    }

    public function store(StoreStudentRequest $request)
    {
        $avatarPath = null;
        if ($request->hasFile('avatar')) {
            $avatarPath = $request->file('avatar')->store('avatars', 'public');
        }
        $user = User::create([
            'name' => $request->name,
            'username' => $request->nis,
            'nis' => $request->nis,
            'classroom_id' => $request->classroom_id,
            'email' => $request->email,
            'phone' => $request->phone,
            'gender' => $request->gender,
            'password' => Hash::make($request->password ?? '12345678'),
            'is_active' => true,
            'avatar' => $avatarPath,
        ]);

        $user->assignRole('siswa');

        // UPDATE REDIRECT: admin.students.index
        return redirect()->route('admin.students.index')->with('success', 'Siswa berhasil ditambahkan');
    }

    public function show(User $student)
    {
        if (!$student->hasRole('siswa')) abort(404);

        $student->load([
            'classroom.homeroomTeacher', 
            'classroom.schedules.subject', 
            'classroom.schedules.studyPeriod', 
            'classroom.schedules.teacher',
            'attachments' 
        ]);

        return view('students.show', compact('student'));
    }

    public function edit(User $student)
    {
        if (!$student->hasRole('siswa')) abort(404);
        $classrooms = Classroom::orderBy('level')->orderBy('name')->get();
        return view('students.edit', compact('student', 'classrooms'));
    }

    public function update(UpdateStudentRequest $request, User $student)
    {
        $data = [
            'name' => $request->name,
            'nis' => $request->nis,
            'username' => $request->nis,
            'classroom_id' => $request->classroom_id,
            'email' => $request->email,
            'phone' => $request->phone,
            'gender' => $request->gender,
        ];

        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        if ($request->hasFile('avatar')) {
            if ($student->avatar && Storage::disk('public')->exists($student->avatar)) {
                Storage::disk('public')->delete($student->avatar);
            }
            $data['avatar'] = $request->file('avatar')->store('avatars', 'public');
        }

        $student->update($data);

        // UPDATE REDIRECT: admin.students.index
        return redirect()->route('admin.students.index')->with('success', 'Data siswa berhasil diperbarui');
    }

    public function destroy(User $student)
    {
        if ($student->avatar && Storage::disk('public')->exists($student->avatar)) {
            Storage::disk('public')->delete($student->avatar);
        }
        
        foreach($student->attachments as $file) {
            if (Storage::disk('public')->exists($file->file_path)) {
                Storage::disk('public')->delete($file->file_path);
            }
        }

        $student->delete();
        
        // UPDATE REDIRECT: admin.students.index
        return redirect()->route('admin.students.index')->with('success', 'Data siswa berhasil dihapus');
    }

    public function generateQr($id)
    {
        $student = User::role('siswa')->findOrFail($id);
        $token = 'S-' . $student->nis . '-' . strtoupper(Str::random(6));
        $student->update(['qr_token' => $token]);
        return back()->with('success', 'QR Code berhasil digenerate ulang.');
    }

    public function printCard($id)
    {
        $student = User::role('siswa')->findOrFail($id);
        if (!$student->qr_token) {
            $token = 'S-' . $student->nis . '-' . strtoupper(Str::random(6));
            $student->update(['qr_token' => $token]);
        }
        return view('students.id_card', compact('student'));
    }

    public function storeAttachment(Request $request, $id)
    {
        $student = User::findOrFail($id);

        $request->validate([
            'file_type' => 'required|string',
            'file'      => 'required|file|mimes:jpg,jpeg,png,pdf|max:2048',
            'description' => 'nullable|string'
        ]);

        $file = $request->file('file');
        $path = $file->store('attachments', 'public');

        $student->attachments()->create([
            'file_type' => $request->file_type,
            'file_name' => $file->getClientOriginalName(),
            'file_path' => $path,
            'mime_type' => $file->getClientMimeType(),
            'description' => $request->description,
        ]);

        return back()->with('success', 'Dokumen berhasil diupload.');
    }

    public function destroyAttachment($id)
    {
        $attachment = Attachment::findOrFail($id);
        
        if (Storage::disk('public')->exists($attachment->file_path)) {
            Storage::disk('public')->delete($attachment->file_path);
        }

        $attachment->delete();

        return back()->with('success', 'Dokumen berhasil dihapus.');
    }
    public function printAllCards(Request $request)
    {
        $request->validate([
            'classroom_id' => 'required|exists:classrooms,id'
        ]);

        $classroom = Classroom::findOrFail($request->classroom_id);
        
        // Ambil siswa di kelas tersebut
        $students = User::role('siswa')
            ->where('classroom_id', $classroom->id)
            ->orderBy('name')
            ->get();

        if ($students->isEmpty()) {
            return back()->with('error', 'Tidak ada siswa di kelas ini.');
        }

        // AUTO GENERATE TOKEN (Jaga-jaga jika ada yang null)
        foreach ($students as $student) {
            if (empty($student->qr_token)) {
                $token = 'S-' . $student->nis . '-' . strtoupper(Str::random(6));
                $student->update(['qr_token' => $token]);
            }
        }

        // Render PDF
        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('students.print_all', compact('students', 'classroom'));
        $pdf->setPaper('a4', 'portrait');

        return $pdf->stream('Kartu_Pelajar_' . $classroom->name . '.pdf');
    }
    // [BARU] Logic Import
    public function import(Request $request) 
    {
        $request->validate([
            'file' => 'required|mimes:xlsx,xls'
        ]);

        try {
            \Maatwebsite\Excel\Facades\Excel::import(new \App\Imports\StudentsImport, $request->file('file'));
            return back()->with('success', 'Data Siswa berhasil diimport!');
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal Import: ' . $e->getMessage());
        }
    }
    // [BARU] Download Template
    public function downloadTemplate()
    {
        return response()->download(public_path('templates/template_siswa.xlsx'));
    }
}