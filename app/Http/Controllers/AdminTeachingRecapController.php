<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\TeachingJournal;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Barryvdh\DomPDF\Facade\Pdf;

class AdminTeachingRecapController extends Controller
{
    public function index(Request $request)
    {
        $month = (int) $request->input('month', date('m'));
        $year = (int) $request->input('year', date('Y'));

        $daysInMonth = Carbon::createFromDate($year, $month)->daysInMonth;
        $dates = range(1, $daysInMonth);

        // 1. Ambil Semua Guru
        $teachers = User::role('guru')->orderBy('name')->get();

        // 2. Ambil Data Jurnal Mengajar
        // Kita hitung (count) berapa jurnal yang dibuat per guru per tanggal
        $journals = TeachingJournal::selectRaw('teacher_id, DATE(date) as log_date, COUNT(*) as total_sessions')
            ->whereYear('date', $year)
            ->whereMonth('date', $month)
            ->groupBy('teacher_id', 'log_date')
            ->get();

        // 3. Mapping Data agar mudah dipanggil di View: $data[teacher_id][tanggal] = jumlah
        $recap = [];
        foreach ($journals as $j) {
            $day = (int) Carbon::parse($j->log_date)->format('j');
            $recap[$j->teacher_id][$day] = $j->total_sessions;
        }

        return view('admin.teaching_recap.index', compact('teachers', 'recap', 'dates', 'daysInMonth', 'month', 'year'));
    }

    public function printPdf(Request $request)
    {
        // (Copy logic yang sama persis dengan index untuk ambil data)
        $month = (int) $request->input('month', date('m'));
        $year = (int) $request->input('year', date('Y'));
        $daysInMonth = Carbon::createFromDate($year, $month)->daysInMonth;
        $dates = range(1, $daysInMonth);

        $teachers = User::role('guru')->orderBy('name')->get();

        $journals = TeachingJournal::selectRaw('teacher_id, DATE(date) as log_date, COUNT(*) as total_sessions')
            ->whereYear('date', $year)
            ->whereMonth('date', $month)
            ->groupBy('teacher_id', 'log_date')
            ->get();

        $recap = [];
        foreach ($journals as $j) {
            $day = (int) Carbon::parse($j->log_date)->format('j');
            $recap[$j->teacher_id][$day] = $j->total_sessions;
        }

        $pdf = Pdf::loadView('admin.teaching_recap.pdf', compact('teachers', 'recap', 'dates', 'daysInMonth', 'month', 'year'));
        $pdf->setPaper('legal', 'landscape');

        return $pdf->stream('Rekap_Mengajar_' . date('M_Y') . '.pdf');
    }
}