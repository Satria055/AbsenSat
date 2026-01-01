<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Classroom;
use App\Models\Subject;
use App\Models\GateAttendance;
use App\Models\StudentPermission;
use App\Models\SchoolProfile;
use App\Models\Schedule;
use App\Models\TeachingJournal;
use App\Models\ClassAttendance;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $now = Carbon::now();
        $todayDate = $now->format('Y-m-d');

        // ====================================================
        // A. DASHBOARD KHUSUS SISWA
        // ====================================================
        if ($user->hasRole('siswa')) {
            $attendance = GateAttendance::where('user_id', $user->id)
                ->whereDate('date', $todayDate)->first();
            
            $permission = StudentPermission::where('student_id', $user->id)
                ->whereDate('date', $todayDate)->first();

            $recapBulanIni = GateAttendance::where('user_id', $user->id)
                ->whereMonth('date', $now->month)
                ->whereYear('date', $now->year)
                ->selectRaw("
                    COUNT(CASE WHEN status = 'Hadir' THEN 1 END) as hadir,
                    COUNT(CASE WHEN status = 'Terlambat' THEN 1 END) as telat,
                    COUNT(CASE WHEN status IN ('Sakit', 'Izin') THEN 1 END) as izin,
                    COUNT(CASE WHEN status = 'Alpha' THEN 1 END) as alpha
                ")
                ->first();

            return view('dashboard.student', compact('attendance', 'permission', 'todayDate', 'recapBulanIni'));
        }

        // ====================================================
        // B. DASHBOARD KHUSUS GURU
        // ====================================================
        elseif ($user->hasRole('guru')) {
            
            // 1. Jadwal Mengajar Guru HARI INI
            $dayName = $now->locale('id')->isoFormat('dddd'); 

            $mySchedules = Schedule::with(['classroom', 'subject', 'studyPeriod'])
                ->where('user_id', $user->id)
                ->where('day_of_week', $dayName) 
                ->orderBy('study_period_id') 
                ->get();

            // 2. Status Absensi Selfie Guru
            $myAttendance = GateAttendance::where('user_id', $user->id)
                ->whereDate('date', $todayDate)->first();

            // 3. Widget Wali Kelas (SUMBER DATA: JURNAL MENGAJAR)
            $myClassroom = Classroom::where('teacher_id', $user->id)->first();
            $homeroomStats = null;
            
            if ($myClassroom) {
                // Kita ambil data dari GateAttendance milik siswa di kelas ini
                $homeroomStats = GateAttendance::whereHas('user', function($q) use ($myClassroom) {
                        $q->where('classroom_id', $myClassroom->id);
                    })
                    ->whereDate('date', $todayDate)
                    ->selectRaw("
                        COUNT(CASE WHEN status IN ('Hadir', 'Terlambat') THEN 1 END) as hadir,
                        COUNT(CASE WHEN status = 'Sakit' THEN 1 END) as sakit,
                        COUNT(CASE WHEN status = 'Izin' THEN 1 END) as izin,
                        COUNT(CASE WHEN status = 'Alpha' THEN 1 END) as alpha
                    ")
                    ->first();
            }

            return view('dashboard.teacher', compact('mySchedules', 'myAttendance', 'myClassroom', 'homeroomStats', 'todayDate'));
        }

        // ====================================================
        // C. DASHBOARD ADMIN (DEFAULT)
        // ====================================================
        // [MODIFIKASI BAGIAN ADMIN - ELSE]
    else {
        // 1. Statistik Card Utama
        $totalGuru = User::role('guru')->count();
        $totalSiswa = User::role('siswa')->count();
        $totalKelas = Classroom::count();
        $totalMapel = Subject::count();

        // 2. Data Grafik Hari Ini (Pakai first() lalu ambil attribute)
        $todayStats = GateAttendance::whereDate('date', $todayDate)
            ->selectRaw("
                COUNT(CASE WHEN status = 'Hadir' THEN 1 END) as hadir,
                COUNT(CASE WHEN status = 'Terlambat' THEN 1 END) as telat,
                COUNT(CASE WHEN status IN ('Sakit', 'Izin') THEN 1 END) as izin,
                COUNT(CASE WHEN status = 'Alpha' THEN 1 END) as alpha,
                COUNT(*) as total_log
            ")
            ->first();

        // [PENTING] Pakai (int) agar pasti angka
        $hadirToday = (int) $todayStats->hadir;
        $telatToday = (int) $todayStats->telat;
        $izinToday  = (int) $todayStats->izin;
        $alphaToday = (int) $todayStats->alpha;
        
        // Hitung Belum Absen
        $belumAbsen = max(0, $totalSiswa - $todayStats->total_log);

        // 3. Data Grafik Tren 7 Hari Terakhir
        $chartLabels = [];
        $chartDataHadir = [];
        $chartDataTelat = [];

        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::now()->subDays($i);
            
            $chartLabels[] = $date->locale('id')->isoFormat('dddd, D/M'); 

            $dailyStats = GateAttendance::whereDate('date', $date->format('Y-m-d'))
                ->selectRaw("
                    COUNT(CASE WHEN status = 'Hadir' THEN 1 END) as hadir, 
                    COUNT(CASE WHEN status = 'Terlambat' THEN 1 END) as terlambat
                ")
                ->first();

            // [PENTING] Pakai (int) agar 0 terdeteksi sebagai angka
            $chartDataHadir[] = (int) ($dailyStats->hadir ?? 0);
            $chartDataTelat[] = (int) ($dailyStats->terlambat ?? 0);
        }
            // 1. Data Tambahan: 5 Siswa Terlambat Hari Ini
            $latestLateStudents = GateAttendance::with('user.classroom')
                // [FIX] Tambahkan Filter whereHas ini:
                ->whereHas('user', function($q) {
                    $q->role('siswa'); // Pastikan HANYA role 'siswa' yang diambil
                })
                ->whereDate('date', $todayDate)
                ->where('status', 'Terlambat')
                ->orderBy('check_in_time', 'desc')
                ->take(5)
                ->get();

            // 2. Data Tambahan: Statistik Kehadiran Guru Hari Ini
            $totalGuruHadir = GateAttendance::whereHas('user', function($q){
                    $q->role('guru');
                })->whereDate('date', $todayDate)->where('status', 'Hadir')->count();
                
            $totalGuruTelat = GateAttendance::whereHas('user', function($q){
                    $q->role('guru');
                })->whereDate('date', $todayDate)->where('status', 'Terlambat')->count();

            $school = SchoolProfile::first();

            return view('dashboard.index', compact(
                'totalGuru', 'totalSiswa', 'totalKelas', 'totalMapel',
                'hadirToday', 'telatToday', 'izinToday', 'alphaToday', 'belumAbsen',
                'chartLabels', 'chartDataHadir', 'chartDataTelat',
                'school',
                'latestLateStudents',
                'totalGuruHadir',
                'totalGuruTelat'
            ));
        }
    }
}