<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\GateAttendance;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Barryvdh\DomPDF\Facade\Pdf;

class TeacherReportController extends Controller
{
    public function index(Request $request)
    {
        $month = (int) $request->input('month', date('m'));
        $year = (int) $request->input('year', date('Y'));

        $daysInMonth = Carbon::createFromDate($year, $month)->daysInMonth;
        $dates = range(1, $daysInMonth);

        // AMBIL DATA GURU SAJA
        $teachers = User::role('guru')->orderBy('name')->get();

        $attendances = GateAttendance::whereYear('date', $year)
            ->whereMonth('date', $month)
            // Filter absensi milik guru saja
            ->whereHas('user', fn($q) => $q->role('guru')) 
            ->get()
            ->groupBy(['user_id', function ($item) {
                return Carbon::parse($item->date)->format('j');
            }]);

        return view('admin.teacher_report.index', compact('teachers', 'attendances', 'dates', 'daysInMonth', 'month', 'year'));
    }

    public function printPdf(Request $request)
    {
        $month = (int) $request->input('month', date('m'));
        $year = (int) $request->input('year', date('Y'));

        $daysInMonth = Carbon::createFromDate($year, $month)->daysInMonth;
        $dates = range(1, $daysInMonth);

        $teachers = User::role('guru')->orderBy('name')->get();

        $attendances = GateAttendance::whereYear('date', $year)
            ->whereMonth('date', $month)
            ->whereHas('user', fn($q) => $q->role('guru'))
            ->get()
            ->groupBy(['user_id', fn($item) => Carbon::parse($item->date)->format('j')]);

        $pdf = Pdf::loadView('admin.teacher_report.pdf', compact('teachers', 'attendances', 'dates', 'daysInMonth', 'month', 'year'));
        $pdf->setPaper('legal', 'landscape');

        return $pdf->stream('Rekap_Absensi_Guru.pdf');
    }
}