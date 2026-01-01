<?php

namespace App\Http\Controllers;

use App\Models\TeacherPermission;
use App\Models\GateAttendance;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;

class TeacherPermissionController extends Controller
{
    // --- SISI GURU ---
    public function index()
    {
        // Guru melihat riwayat izinnya sendiri
        $permissions = TeacherPermission::where('user_id', auth()->id())->latest()->get();
        return view('teacher_permissions.my_index', compact('permissions'));
    }

    public function create()
    {
        return view('teacher_permissions.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'date'     => 'required|date|after_or_equal:today',
            'reason'   => 'required|in:S,I,D',
            'evidence' => 'nullable|image|max:2048', // Opsional jika mendadak sakit
            'note_for_substitute' => 'nullable|string' // Tugas untuk siswa
        ]);

        $path = null;
        if ($request->hasFile('evidence')) {
            $path = $request->file('evidence')->store('teacher_permissions', 'public');
        }

        TeacherPermission::create([
            'user_id' => auth()->id(),
            'date'    => $request->date,
            'reason'  => $request->reason,
            'description' => $request->description,
            'note_for_substitute' => $request->note_for_substitute,
            'evidence_path' => $path,
            'status' => 'pending'
        ]);

        return redirect()->route('teacher-permissions.my_index')->with('success', 'Pengajuan izin berhasil dikirim.');
    }

    // --- SISI ADMIN ---
    public function adminIndex(Request $request)
    {
        // PERBAIKAN DI SINI: Tambahkan (int) agar data dibaca sebagai angka
        $month = (int) $request->input('month', date('m')); 
        $year  = (int) $request->input('year', date('Y'));
        
        $status = $request->input('status'); // Opsional

        $query = TeacherPermission::with('user')
            ->whereMonth('date', $month)
            ->whereYear('date', $year);

        // Filter Status jika dipilih
        if ($status) {
            $query->where('status', $status);
        }

        // Urutkan: Pending paling atas, lalu tanggal terbaru
        $permissions = $query->orderByRaw("FIELD(status, 'pending', 'approved', 'rejected')")
            ->latest()
            ->get();

        // Jangan lupa kirim variabel ke view agar filter tidak error
        return view('admin.teacher_permissions.index', compact('permissions', 'month', 'year', 'status'));
    }

    public function approve(Request $request, $id)
    {
        $permission = TeacherPermission::findOrFail($id);
        $status = $request->input('status'); // 'approved' / 'rejected'

        DB::transaction(function () use ($permission, $status) {
            $permission->update([
                'status' => $status,
                'approved_by' => auth()->id()
            ]);

            // Jika DISETUJUI -> Masuk ke Absensi Gerbang
            if ($status == 'approved') {
                $statusText = match($permission->reason) {
                    'S' => 'Sakit',
                    'I' => 'Izin',
                    'D' => 'Dinas Luar',
                    default => 'Izin'
                };

                GateAttendance::updateOrCreate(
                    [
                        'user_id' => $permission->user_id,
                        'date'    => $permission->date
                    ],
                    [
                        'status' => $statusText,
                        'check_in_time' => null,
                        'check_out_time' => null,
                        'device_info' => 'E-Izin Guru',
                        'photo_path' => $permission->evidence_path
                    ]
                );
            }
        });

        return back()->with('success', 'Status izin guru diperbarui.');
    }
    public function adminEdit($id)
    {
        $permission = TeacherPermission::with('user')->findOrFail($id);
        return view('admin.teacher_permissions.edit', compact('permission'));
    }
    public function adminUpdate(Request $request, $id)
    {
        $permission = TeacherPermission::findOrFail($id);
        
        $request->validate([
            'date' => 'required|date',
            'reason' => 'required|in:S,I,D',
            'status' => 'required|in:pending,approved,rejected',
            'description' => 'nullable|string'
        ]);
        
        DB::transaction(function () use ($request, $permission) {
            // Bersihkan data lama di GateAttendance
            \App\Models\GateAttendance::where('user_id', $permission->user_id)
                ->where('date', $permission->date)
                ->delete();

            // Update Permission
            $permission->update([
                'date' => $request->date,
                'reason' => $request->reason,
                'status' => $request->status,
                'description' => $request->description,
                'approved_by' => $request->status == 'approved' ? auth()->id() : null
            ]);

            // Re-create GateAttendance jika Approved
            if ($request->status == 'approved') {
                $statusText = match($request->reason) {
                    'S' => 'Sakit', 'I' => 'Izin', 'D' => 'Dinas Luar', default => 'Izin'
                };
                
                \App\Models\GateAttendance::create([
                    'user_id' => $permission->user_id,
                    'date'    => $request->date,
                    'status'  => $statusText,
                    'device_info' => 'E-Izin (Admin Edit)',
                    'photo_path'  => $permission->evidence_path
                ]);
            }
        });

        return redirect()->route('admin.teacher-permissions.index')->with('success', 'Data izin guru diperbarui.');
    }
    public function adminDestroy($id)
    {
        $permission = TeacherPermission::findOrFail($id);
        
         DB::transaction(function () use ($permission) {
             \App\Models\GateAttendance::where('user_id', $permission->user_id)
                ->where('date', $permission->date)
                ->delete();
                
             if ($permission->evidence_path && \Illuminate\Support\Facades\Storage::disk('public')->exists($permission->evidence_path)) {
                \Illuminate\Support\Facades\Storage::disk('public')->delete($permission->evidence_path);
             }

             $permission->delete();
         });
         
         return back()->with('success', 'Data izin guru dihapus.');
    }
    public function printPdf(Request $request)
    {
        // 1. Ambil Filter (Sama seperti adminIndex)
        $month = (int) $request->input('month', date('m'));
        $year  = (int) $request->input('year', date('Y'));
        $status = $request->input('status');

        // 2. Query Data
        $query = TeacherPermission::with('user')
            ->whereMonth('date', $month)
            ->whereYear('date', $year);

        if ($status) {
            $query->where('status', $status);
        }

        // Urutkan berdasarkan tanggal (Kronologis) untuk laporan
        $permissions = $query->orderBy('date', 'asc')->get();

        // 3. Generate PDF
        // Kita gunakan kertas Landscape agar kolom Keterangan/Tugas muat
        $pdf = Pdf::loadView('admin.teacher_permissions.pdf', compact('permissions', 'month', 'year', 'status'));
        $pdf->setPaper('a4', 'landscape');

        return $pdf->stream('Rekap_Izin_Guru.pdf');
    }
}