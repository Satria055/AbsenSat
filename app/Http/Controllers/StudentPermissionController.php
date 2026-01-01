<?php

namespace App\Http\Controllers;

use App\Models\StudentPermission;
use App\Models\GateAttendance;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class StudentPermissionController extends Controller
{
    // --- BAGIAN SISWA ---

    public function create()
    {
        return view('permissions.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'date' => 'required|date|after_or_equal:today',
            'reason' => 'required|in:S,I',
            'description' => 'required|string',
            'evidence' => 'required|image|max:2048', // Wajib ada bukti
        ]);

        $path = $request->file('evidence')->store('permissions', 'public');

        StudentPermission::create([
            'student_id' => auth()->id(),
            'date' => $request->date,
            'reason' => $request->reason,
            'description' => $request->description,
            'evidence_path' => $path,
            'status' => 'pending'
        ]);

        return redirect()->route('dashboard')->with('success', 'Permohonan izin berhasil dikirim. Menunggu persetujuan.');
    }

    // --- BAGIAN ADMIN ---

    public function index(Request $request)
    {
        // PERBAIKAN DI SINI: Tambahkan (int) untuk memaksa jadi angka
        $month = (int) $request->input('month', date('m')); 
        $year  = (int) $request->input('year', date('Y'));
        
        $status = $request->input('status');
        $classroomId = $request->input('classroom_id');

        // 2. Query Dasar
        // Menambahkan 'approver' agar nama admin yang menyetujui muncul di view
        $query = StudentPermission::with(['student.classroom', 'approver']) 
            ->whereMonth('date', $month)
            ->whereYear('date', $year);

        // 3. Filter Status (Jika ada)
        if ($status) {
            $query->where('status', $status);
        }

        // 4. Filter Kelas (Jika ada)
        if ($classroomId) {
            $query->whereHas('student', function($q) use ($classroomId) {
                $q->where('classroom_id', $classroomId);
            });
        }

        // 5. Eksekusi (Sorting: Pending paling atas)
        $permissions = $query->orderByRaw("FIELD(status, 'pending', 'approved', 'rejected')")
            ->latest('date')
            ->get();

        // 6. Data Kelas untuk Dropdown
        $classrooms = \App\Models\Classroom::orderBy('level')->orderBy('name')->get();

        return view('permissions.index', compact('permissions', 'classrooms', 'month', 'year', 'status', 'classroomId'));
    }

    public function approve(Request $request, $id)
    {
        $permission = StudentPermission::findOrFail($id);
        $status = $request->input('status'); // 'approved' atau 'rejected'

        DB::transaction(function () use ($permission, $status) {
            // 1. Update Status di Tabel Permission
            $permission->update([
                'status' => $status,
                'approved_by' => auth()->id()
            ]);

            // 2. JIKA APPROVED -> Masukkan ke Gate Attendance (Absensi Gerbang)
            // Agar otomatis tercatat "Sakit/Izin" di laporan harian & bulanan
            if ($status == 'approved') {
                GateAttendance::updateOrCreate(
                    [
                        'user_id' => $permission->student_id,
                        'date'    => $permission->date
                    ],
                    [
                        'status' => $permission->reason == 'S' ? 'Sakit' : 'Izin',
                        'check_in_time' => null,
                        'check_out_time' => null,
                        'device_info' => 'E-Izin System',
                        'photo_path' => $permission->evidence_path // Pakai foto surat sebagai bukti
                    ]
                );
            }
        });

        return back()->with('success', 'Status permohonan berhasil diperbarui.');
    }
    public function edit($id)
    {
        $permission = StudentPermission::with('student')->findOrFail($id);
        return view('permissions.edit', compact('permission'));
    }
    public function update(Request $request, $id)
    {
        $permission = StudentPermission::findOrFail($id);
        
        $request->validate([
            'date' => 'required|date',
            'reason' => 'required|in:S,I',
            'status' => 'required|in:pending,approved,rejected',
            'description' => 'nullable|string'
        ]);

        DB::transaction(function () use ($request, $permission) {
            // Hapus data absensi lama (jika tanggal/status berubah)
            \App\Models\GateAttendance::where('user_id', $permission->student_id)
                ->where('date', $permission->date)
                ->delete();

            // Update Data
            $permission->update([
                'date' => $request->date,
                'reason' => $request->reason,
                'status' => $request->status,
                'description' => $request->description,
                'approved_by' => $request->status == 'approved' ? auth()->id() : null
            ]);

            // Jika Status Akhirnya Approved, Buat Absensi Baru
            if ($request->status == 'approved') {
                \App\Models\GateAttendance::create([
                    'user_id' => $permission->student_id,
                    'date'    => $request->date, 
                    'status'  => $request->reason == 'S' ? 'Sakit' : 'Izin',
                    'device_info' => 'E-Izin (Admin Edit)',
                    'photo_path'  => $permission->evidence_path
                ]);
            }
        });

        return redirect()->route('admin.permissions.index')->with('success', 'Data izin siswa diperbarui.');
    }
    public function destroy($id)
    {
        $permission = StudentPermission::findOrFail($id);

        DB::transaction(function () use ($permission) {
            // Hapus Absensi Harian Terkait
            \App\Models\GateAttendance::where('user_id', $permission->student_id)
                ->where('date', $permission->date)
                ->delete();

            // Hapus File Bukti
            if ($permission->evidence_path && \Illuminate\Support\Facades\Storage::disk('public')->exists($permission->evidence_path)) {
                \Illuminate\Support\Facades\Storage::disk('public')->delete($permission->evidence_path);
            }

            $permission->delete();
        });

        return back()->with('success', 'Data izin siswa dihapus.');
    }
}