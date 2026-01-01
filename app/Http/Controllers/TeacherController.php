<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Subject;
use App\Http\Requests\StoreTeacherRequest;
use App\Http\Requests\UpdateTeacherRequest;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use App\Models\Attachment;
use Illuminate\Http\Request;

class TeacherController extends Controller
{
    public function index(Request $request)
    {
        // Query Builder untuk Guru
        $query = User::role('guru')->with('subjects');

        // --- LOGIKA FILTER MAPEL (BARU) ---
        if ($request->has('subject_id') && $request->subject_id != '') {
            // Cari guru yang memiliki relasi dengan subject_id tertentu
            $query->whereHas('subjects', function($q) use ($request) {
                $q->where('id', $request->subject_id);
            });
        }

        $teachers = $query->latest()->get();

        // Ambil semua mapel untuk opsi filter di View
        $subjects = \App\Models\Subject::orderBy('name')->get();
        
        return view('teachers.index', compact('teachers', 'subjects'));
    }

    public function create()
    {
        $subjects = Subject::orderBy('name')->get();
        return view('teachers.create', compact('subjects'));
    }

    public function store(StoreTeacherRequest $request)
    {
        $avatarPath = null;
        if ($request->hasFile('avatar')) {
            $avatarPath = $request->file('avatar')->store('avatars', 'public');
        }

        $user = User::create([
            'name' => $request->name,
            'username' => $request->nip,
            'nip' => $request->nip,
            'email' => $request->email,
            'phone' => $request->phone,
            'gender' => $request->gender,
            'password' => Hash::make($request->password),
            'is_active' => true,
            'avatar' => $avatarPath,
        ]);

        $user->assignRole('guru');
        
        if ($request->has('subjects')) {
            $user->subjects()->sync($request->subjects);
        }

        // UPDATE REDIRECT: admin.teachers.index
        return redirect()->route('admin.teachers.index')
            ->with('success', 'Data Guru berhasil ditambahkan');
    }

    public function show(User $teacher)
    {
        if (!$teacher->hasRole('guru')) abort(404);

        $teacher->load([
            'teachingSchedules.classroom', 
            'teachingSchedules.subject', 
            'teachingSchedules.studyPeriod',
            'subjects',
            'attachments'
        ]);

        $schedules = $teacher->teachingSchedules->sortBy('studyPeriod.start_time')->groupBy('day_of_week');
        $days = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];

        return view('teachers.show', compact('teacher', 'schedules', 'days'));
    }

    public function edit(User $teacher)
    {
        if (!$teacher->hasRole('guru')) abort(404);

        $subjects = Subject::orderBy('name')->get();
        $teacher->load('subjects');

        return view('teachers.edit', compact('teacher', 'subjects'));
    }

    public function update(UpdateTeacherRequest $request, User $teacher)
    {
        $data = [
            'name' => $request->name,
            'nip' => $request->nip,
            'username' => $request->nip,
            'email' => $request->email,
            'phone' => $request->phone,
            'gender' => $request->gender,
        ];

        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        if ($request->hasFile('avatar')) {
            if ($teacher->avatar && Storage::disk('public')->exists($teacher->avatar)) {
                Storage::disk('public')->delete($teacher->avatar);
            }
            $data['avatar'] = $request->file('avatar')->store('avatars', 'public');
        }

        $teacher->update($data);

        if ($request->has('subjects')) {
            $teacher->subjects()->sync($request->subjects);
        } else {
            $teacher->subjects()->detach();
        }

        // UPDATE REDIRECT: admin.teachers.index
        return redirect()->route('admin.teachers.index')
            ->with('success', 'Data Guru berhasil diperbarui');
    }
    
    public function destroy(User $teacher)
    {
        $teacher->subjects()->detach();

        if ($teacher->avatar && Storage::disk('public')->exists($teacher->avatar)) {
            Storage::disk('public')->delete($teacher->avatar);
        }

        $teacher->delete();

        // UPDATE REDIRECT: admin.teachers.index
        return redirect()->route('admin.teachers.index')
            ->with('success', 'Data Guru berhasil dihapus');
    }
    public function storeAttachment(Request $request, $id)
    {
        $teacher = User::role('guru')->findOrFail($id);

        $request->validate([
            'file_type' => 'required|string',
            'file'      => 'required|file|mimes:jpg,jpeg,png,pdf,doc,docx|max:5120', // Max 5MB
            'description' => 'nullable|string'
        ]);

        $file = $request->file('file');
        $path = $file->store('attachments', 'public');

        $teacher->attachments()->create([
            'file_type' => $request->file_type,
            'file_name' => $file->getClientOriginalName(),
            'file_path' => $path,
            'mime_type' => $file->getClientMimeType(),
            'description' => $request->description,
        ]);

        return back()->with('success', 'Dokumen guru berhasil diupload.');
    }
    public function destroyAttachment($id)
    {
        $attachment = Attachment::findOrFail($id);
        
        // Security Check: Pastikan yg dihapus adalah milik guru (opsional)
        
        if (Storage::disk('public')->exists($attachment->file_path)) {
            Storage::disk('public')->delete($attachment->file_path);
        }

        $attachment->delete();

        return back()->with('success', 'Dokumen berhasil dihapus.');
    }
    // [BARU] Import Excel Guru
    public function import(Request $request) 
    {
        $request->validate([
            'file' => 'required|mimes:xlsx,xls'
        ]);

        try {
            \Maatwebsite\Excel\Facades\Excel::import(new \App\Imports\TeachersImport, $request->file('file'));
            
            return back()->with('success', 'Data Guru berhasil diimport!');
        } catch (\Maatwebsite\Excel\Validators\ValidationException $e) {
             $failures = $e->failures();
             return back()->with('error', 'Gagal Import: Baris ke-'.$failures[0]->row().' error ('.$failures[0]->errors()[0].')');
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal Import: ' . $e->getMessage());
        }
    }
}