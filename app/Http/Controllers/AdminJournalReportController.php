<?php

namespace App\Http\Controllers;

use App\Models\TeachingJournal;
use App\Models\Classroom;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Barryvdh\DomPDF\Facade\Pdf;

class AdminJournalReportController extends Controller
{
    public function index(Request $request)
    {
        // Filter
        $startDate = $request->input('start_date', Carbon::now()->startOfMonth()->format('Y-m-d'));
        $endDate   = $request->input('end_date', Carbon::now()->endOfMonth()->format('Y-m-d'));
        $classroomId = $request->input('classroom_id');

        $query = TeachingJournal::with(['teacher', 'classroom', 'subject', 'attendances.student'])
            ->whereBetween('date', [$startDate, $endDate])
            ->orderBy('date', 'desc')
            ->orderBy('start_time', 'desc');

        if ($classroomId) {
            $query->where('classroom_id', $classroomId);
        }

        $journals = $query->get();
        $classrooms = Classroom::all();

        return view('admin.journal_report.index', compact('journals', 'startDate', 'endDate', 'classrooms', 'classroomId'));
    }

    // Export PDF
    public function printPdf(Request $request)
    {
        // 1. Ambil Filter (Sama seperti index)
        $startDate = $request->input('start_date', Carbon::now()->startOfMonth()->format('Y-m-d'));
        $endDate   = $request->input('end_date', Carbon::now()->endOfMonth()->format('Y-m-d'));
        $classroomId = $request->input('classroom_id');

        // 2. Query Data
        $query = TeachingJournal::with(['teacher', 'classroom', 'subject', 'attendances'])
            ->whereBetween('date', [$startDate, $endDate])
            ->orderBy('date', 'asc') // Urutkan tanggal naik untuk laporan (kronologis)
            ->orderBy('start_time', 'asc');

        if ($classroomId) {
            $query->where('classroom_id', $classroomId);
        }

        $journals = $query->get();
        
        // Data pendukung untuk Header Laporan
        $classrooms = Classroom::all(); 

        // 3. Generate PDF
        $pdf = Pdf::loadView('admin.journal_report.pdf', compact('journals', 'startDate', 'endDate', 'classrooms', 'classroomId'));
        
        // Set Kertas Landscape agar muat kolom Materi yang lebar
        $pdf->setPaper('a4', 'landscape');

        // 4. Return Stream (Tampilkan di Browser)
        return $pdf->stream('Laporan_Jurnal_Mengajar.pdf');
    }
}