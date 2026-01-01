<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Classroom;
use App\Models\GateAttendance;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Barryvdh\DomPDF\Facade\Pdf;

class GateReportController extends Controller
{
    public function index(Request $request)
    {
        // Filter Bulan & Tahun (Default: Bulan ini)
        $month = (int) $request->input('month', date('m'));
        $year = (int) $request->input('year', date('Y'));
        $classroomId = $request->input('classroom_id');

        // Generate array tanggal 1 s/d jumlah hari di bulan tersebut
        $daysInMonth = Carbon::createFromDate($year, $month)->daysInMonth;
        $dates = range(1, $daysInMonth);

        // Ambil Siswa (Filter Kelas jika ada)
        $studentsQuery = User::role('siswa')->orderBy('name');
        if ($classroomId) {
            $studentsQuery->where('classroom_id', $classroomId);
        }
        $students = $studentsQuery->get();

        // Ambil Data Absensi dalam range bulan tersebut
        // Kita group by user_id dan tanggal agar mudah di-mapping
        $attendances = GateAttendance::whereYear('date', $year)
            ->whereMonth('date', $month)
            ->get()
            ->groupBy(['user_id', function ($item) {
                return Carbon::parse($item->date)->format('j'); // Group by tanggal (1, 2, 3...)
            }]);

        // Data Master Kelas untuk Filter
        $classrooms = Classroom::orderBy('level')->orderBy('name')->get();

        return view('gate.report', compact(
            'students', 'attendances', 'dates', 'daysInMonth', 
            'month', 'year', 'classrooms', 'classroomId'
        ));
    }
    
    public function printPdf(Request $request)
    {
        // 1. Ambil Data (Copy logic dari index agar filter tetap jalan)
        $month = (int) $request->input('month', date('m'));
        $year = (int) $request->input('year', date('Y'));
        $classroomId = $request->input('classroom_id');

        $daysInMonth = Carbon::createFromDate($year, $month)->daysInMonth;
        $dates = range(1, $daysInMonth);

        $studentsQuery = User::role('siswa')->orderBy('name');
        $className = 'Semua Kelas'; // Untuk Judul Laporan

        if ($classroomId) {
            $studentsQuery->where('classroom_id', $classroomId);
            $cls = Classroom::find($classroomId);
            if($cls) $className = "$cls->level $cls->name";
        }
        $students = $studentsQuery->get();

        $attendances = GateAttendance::whereYear('date', $year)
            ->whereMonth('date', $month)
            ->get()
            ->groupBy(['user_id', function ($item) {
                return Carbon::parse($item->date)->format('j');
            }]);

        // 2. Setup PDF
        // Kita gunakan view khusus 'gate.report_pdf' agar desainnya bersih (tanpa sidebar/navbar)
        $pdf = Pdf::loadView('gate.report_pdf', compact(
            'students', 'attendances', 'dates', 'daysInMonth', 
            'month', 'year', 'className'
        ));

        // Set Kertas A4 Landscape agar muat 31 hari
        $pdf->setPaper('a4', 'landscape');

        // 3. Download / Stream
        $filename = 'Rekap_Absensi_' . $className . '_' . date('M_Y') . '.pdf';
        return $pdf->stream($filename); // stream() untuk preview, download() untuk paksa unduh
    }
}