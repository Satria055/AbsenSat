<?php

namespace App\Http\Controllers;

use App\Models\GateAttendance;
use App\Models\Classroom;
use App\Models\SchoolProfile; 
use Illuminate\Http\Request;
use Carbon\Carbon;
use Barryvdh\DomPDF\Facade\Pdf; 

class GateAttendanceController extends Controller
{
    public function index(Request $request)
    {
        $date = $request->input('date', Carbon::today()->format('Y-m-d'));
        $classroomId = $request->input('classroom_id');

        // --- FILTER QUERY UTAMA ---
        $query = GateAttendance::with(['user.classroom'])
            // [FIX CRITICAL] Filter Wajib: HANYA SISWA
            // Ini mencegah data Selfie Guru muncul di tabel monitoring ini
            ->whereHas('user', function($q) {
                $q->role('siswa'); 
            })
            ->whereDate('date', $date)
            ->orderBy('updated_at', 'desc');

        // Filter Kelas (Dipakai oleh Admin filter manual, atau Link dari Dashboard Wali Kelas)
        if ($classroomId) {
            $query->whereHas('user', function($q) use ($classroomId) {
                $q->where('classroom_id', $classroomId);
            });
        }

        $attendances = $query->get();

        // Summary Logic (Hanya menghitung Siswa)
        $summary = [
            'hadir' => $attendances->where('status', 'Hadir')->count(),
            'telat' => $attendances->where('status', 'Terlambat')->count(),
            'izin'  => $attendances->whereIn('status', ['Izin', 'Sakit'])->count(),
            'alpha' => $attendances->where('status', 'Alpha')->count(),
        ];

        $classrooms = Classroom::orderBy('level')->orderBy('name')->get();

        return view('gate.index', compact('attendances', 'date', 'classrooms', 'classroomId', 'summary'));
    }

    public function destroy($id)
    {
        $attendance = GateAttendance::findOrFail($id);
        $attendance->delete();

        return back()->with('success', 'Data absensi berhasil direset/dihapus.');
    }

    public function printPdf(Request $request)
    {
        $date = $request->input('date', Carbon::today()->format('Y-m-d'));
        $classroomId = $request->input('classroom_id');

        // --- FILTER QUERY PDF (SAMA) ---
        $query = GateAttendance::with(['user.classroom'])
            // [FIX CRITICAL] Filter Wajib: HANYA SISWA
            ->whereHas('user', function($q) {
                $q->role('siswa');
            })
            ->whereDate('date', $date)
            ->orderBy('user_id'); // Urut nama/ID untuk rapi

        if ($classroomId) {
            $query->whereHas('user', function($q) use ($classroomId) {
                $q->where('classroom_id', $classroomId);
            });
            $className = Classroom::find($classroomId)->name ?? 'Semua Kelas';
        } else {
            $className = 'Semua Kelas';
        }

        $attendances = $query->get();
        $school = SchoolProfile::first();

        $summary = [
            'hadir' => $attendances->where('status', 'Hadir')->count(),
            'telat' => $attendances->where('status', 'Terlambat')->count(),
            'izin'  => $attendances->whereIn('status', ['Izin', 'Sakit'])->count(),
            'alpha' => $attendances->where('status', 'Alpha')->count(),
            'total' => $attendances->count()
        ];

        $pdf = Pdf::loadView('gate.monitoring_pdf', compact(
            'attendances', 'date', 'className', 'summary', 'school'
        ));

        $pdf->setPaper('a4', 'portrait');

        return $pdf->stream('Laporan_Harian_Siswa_' . $date . '.pdf');
    }
}