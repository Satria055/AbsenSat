<?php

namespace App\Http\Controllers;

use App\Models\TeachingJournal;
use Illuminate\Http\Request;

class AdminJournalController extends Controller
{
    public function index(Request $request)
    {
        $date = $request->input('date', date('Y-m-d'));

        // Ambil Jurnal Mengajar Hari Ini
        $journals = TeachingJournal::with(['teacher', 'classroom', 'subject', 'schedule.studyPeriod'])
            ->where('date', $date)
            ->orderBy('created_at', 'desc')
            ->get();

        return view('admin.journal.index', compact('journals', 'date'));
    }
}