<?php

namespace App\Http\Controllers;

use App\Models\GateAttendance;
use App\Models\User;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Barryvdh\DomPDF\Facade\Pdf;

class AdminTeacherAttendanceController extends Controller
{
    public function index(Request $request)
    {
        // Default tanggal hari ini
        $date = $request->input('date', date('Y-m-d'));
        
        // Ambil Data Absensi khusus Role Guru
        // Relasi 'user' dipanggil untuk mengambil nama guru
        $attendances = GateAttendance::whereDate('date', $date)
            ->whereHas('user', function($q) {
                $q->role('guru'); // Pastikan Spatie Role Guru sudah ada
            })
            ->with('user')
            ->orderBy('check_in_time', 'desc')
            ->get();

        return view('admin.teacher_attendance.index', compact('attendances', 'date'));
    }
    public function printPdf(Request $request)
    {
        $date = $request->input('date', date('Y-m-d'));
        
        $attendances = GateAttendance::whereDate('date', $date)
            ->whereHas('user', function($q) {
                $q->role('guru');
            })
            ->with('user')
            ->orderBy('check_in_time', 'asc') // Urutkan berdasarkan jam datang
            ->get();

        $pdf = Pdf::loadView('admin.teacher_attendance.pdf', compact('attendances', 'date'));
        $pdf->setPaper('a4', 'portrait'); // Harian cukup Portrait

        return $pdf->stream('Log_Harian_Guru_' . $date . '.pdf');
    }
}