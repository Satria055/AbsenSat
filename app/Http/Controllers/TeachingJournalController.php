<?php

namespace App\Http\Controllers;

use App\Models\Schedule;
use App\Models\TeachingJournal;
use App\Models\ClassAttendance;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class TeachingJournalController extends Controller
{
    // 1. Halaman Utama: Menampilkan Jadwal Hari Ini
    public function index()
    {
        $user = auth()->user();
        
        // Tentukan Hari Ini
        $now = Carbon::now();
        $dayMap = [
            'Monday' => 'Senin', 'Tuesday' => 'Selasa', 'Wednesday' => 'Rabu',
            'Thursday' => 'Kamis', 'Friday' => 'Jumat', 'Saturday' => 'Sabtu', 'Sunday' => 'Minggu'
        ];
        $todayName = $dayMap[$now->format('l')];
        $todayDate = $now->format('Y-m-d');

        // Ambil Jadwal Guru Hari Ini
        $schedules = Schedule::with(['classroom', 'subject', 'studyPeriod'])
            // --- PERBAIKAN DI SINI (Ganti teacher_id jadi user_id) ---
            ->where('user_id', $user->id) 
            // ---------------------------------------------------------
            ->where('day_of_week', $todayName)
            ->orderBy('study_period_id')
            ->get();

        // Cek status pengisian jurnal
        foreach($schedules as $sched) {
            $sched->today_journal = TeachingJournal::where('schedule_id', $sched->id)
                ->where('date', $todayDate)
                ->first();
        }

        return view('teacher_journal.index', compact('schedules', 'todayName', 'todayDate'));
    }

    // 2. Form Isi Jurnal
    public function create(Schedule $schedule)
    {
        // --- PERBAIKAN DI SINI (Ganti teacher_id jadi user_id) ---
        // Security Check: Pastikan ini jadwal milik guru yang login
        if ($schedule->user_id != auth()->id()) {
            abort(403, 'Anda tidak memiliki akses ke jadwal ini.');
        }
        // ---------------------------------------------------------

        $students = $schedule->classroom->students()->orderBy('name')->get();
        $today = now()->format('Y-m-d');
        $gateStatuses = \App\Models\GateAttendance::whereDate('date', $today)
            ->whereIn('user_id', $students->pluck('id'))
            ->pluck('status', 'user_id')
            ->toArray();

        return view('teacher_journal.create', compact('schedule', 'students', 'gateStatuses'));
    }

    // 3. Simpan Jurnal & Absensi
    public function store(Request $request, Schedule $schedule)
    {
        $request->validate([
            'topic'           => 'required|string|max:255',
            'photo'           => 'nullable|image|max:5120',
            'teaching_module' => 'nullable|file|mimes:pdf,doc,docx|max:5120', // Validasi RPP
            'attendance'      => 'required|array',
            'evidence.*'      => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048', // Validasi Surat
        ]);

        DB::transaction(function () use ($request, $schedule) {
            
            // 1. Upload Foto Kegiatan
            $photoPath = null;
            if ($request->hasFile('photo')) {
                $photoPath = $request->file('photo')->store('journal_photos', 'public');
            }

            // 2. Upload Modul Ajar (BARU)
            $modulePath = null;
            if ($request->hasFile('teaching_module')) {
                $modulePath = $request->file('teaching_module')->store('teaching_modules', 'public');
            }

            // Simpan Header
            $journal = TeachingJournal::create([
                'schedule_id'  => $schedule->id,
                'teacher_id'   => auth()->id(),
                'classroom_id' => $schedule->classroom_id,
                'subject_id'   => $schedule->subject_id,
                'date'         => now()->format('Y-m-d'),
                'start_time'   => now()->format('H:i:s'),
                'topic'        => $request->topic,
                'notes'        => $request->notes,
                'photo_path'   => $photoPath,
                'teaching_module_path' => $modulePath, // <--- Simpan Path Modul
            ]);

            // Simpan Detail & Bukti Surat
            foreach ($request->attendance as $studentId => $status) {
                
                // Cek apakah ada file bukti untuk siswa ini?
                $evidencePath = null;
                if ($request->hasFile("evidence.$studentId")) {
                    $evidencePath = $request->file("evidence.$studentId")->store('attendance_evidence', 'public');
                }

                ClassAttendance::create([
                    'journal_id'    => $journal->id,
                    'student_id'    => $studentId,
                    'status'        => $status,
                    'evidence_path' => $evidencePath, // <--- Simpan Path Surat
                ]);
            }
        });

        return redirect()->route('teacher-journal.index')
            ->with('success', 'Jurnal berhasil disimpan.');
    }
}