<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\AttendanceRule;
use App\Models\GateAttendance;
use Illuminate\Http\Request;
use Carbon\Carbon;
use App\Jobs\SendWhatsappNotification;
use App\Events\StudentScanned;

class GateScannerController extends Controller
{
    public function index()
    {
        return view('gate.scanner');
    }

    public function process(Request $request)
    {
        $request->validate(['qr_token' => 'required|string']);

        $token = $request->qr_token;
        $now = Carbon::now(); // Pastikan Timezone di config/app.php sudah 'Asia/Jakarta'
        $today = $now->format('Y-m-d');
        $timeNow = $now->format('H:i:s');
        
        // --- 1. OPTIMASI QUERY (Eager Load Classroom) ---
        $student = User::with('classroom') // Load relasi kelas di sini
            ->where('qr_token', $token)
            ->role('siswa')
            ->first();

        if (!$student) {
            return response()->json([
                'status' => 'error', 
                'message' => 'QR Code Tidak Dikenali!', 
                'sound' => 'error'
            ], 404);
        }

        // --- 2. LOGIKA HARI ---
        $dayMap = [
            'Monday' => 'Senin', 'Tuesday' => 'Selasa', 'Wednesday' => 'Rabu',
            'Thursday' => 'Kamis', 'Friday' => 'Jumat', 'Saturday' => 'Sabtu', 'Sunday' => 'Minggu'
        ];
        $dayName = $dayMap[$now->format('l')];

        // Cache Rules bisa dipertimbangkan nanti jika traffic sangat tinggi
        $rule = AttendanceRule::where('type', 'siswa')
            ->where('day_of_week', $dayName)
            ->first();

        if (!$rule) {
            return response()->json([
                'status' => 'error',
                'message' => "Tidak ada jadwal absen hari $dayName!",
                'user' => $this->formatUser($student),
                'sound' => 'error'
            ], 400);
        }

        // --- 3. CEK DATA ABSENSI ---
        $attendance = GateAttendance::firstOrCreate(
            ['user_id' => $student->id, 'date' => $today],
            ['status' => 'Alpha'] // Default status sebelum scan
        );

        // --- LOGIKA SCAN MASUK ---
        if ($timeNow >= $rule->check_in_start && $timeNow <= $rule->check_in_end) {
            
            // Cek apakah sudah absen masuk?
            if ($attendance->check_in_time) {
                return response()->json([
                    'status' => 'warning',
                    'message' => 'Anda Sudah Absen Masuk Pukul ' . $attendance->check_in_time,
                    'user' => $this->formatUser($student),
                    'sound' => 'warning'
                ]);
            }

            // Status Logic
            $status = ($timeNow <= $rule->late_limit) ? 'Hadir' : 'Terlambat';
            
            // Override Logic: Jika sebelumnya Izin/Sakit, ubah jadi Hadir (Siswa masuk meski sakit)
            // Opsional: Anda bisa menambahkan log note jika perlu
            
            $attendance->update([
                'check_in_time' => $timeNow,
                'status' => $status,
                'device_info' => $request->device_name ?? $request->ip()
            ]);
            // [BARU] KIRIM DATA REALTIME KE DASHBOARD
            // Load data user dan kelas agar lengkap saat diterima dashboard
            $student->load('classroom'); 
            
            StudentScanned::dispatch([
                'name' => $student->name,
                'avatar' => $student->avatar,
                'status' => $status, // 'Hadir', 'Terlambat', atau 'Pulang'
                'time' => $timeNow,
                'classroom' => $student->classroom ? ($student->classroom->level . ' ' . $student->classroom->name) : 'No Class'
            ]);
            
            // Kirim WA (Hanya jika belum pernah dikirim hari ini - logic sederhana)
            if ($student->phone) {
                $pesan = "*Laporan Kehadiran*\n\n" .
                         "Nama: *{$student->name}*\n" .
                         "Waktu: {$timeNow} WIB\n" .
                         "Status: *{$status}*\n\n" .
                         "Terima Kasih.";
                SendWhatsappNotification::dispatch($student->phone, $pesan);
            }

            return response()->json([
                'status' => 'success',
                'message' => "Berhasil Masuk! ($status)",
                'user' => $this->formatUser($student),
                'check_in' => $timeNow,
                'sound' => $status == 'Terlambat' ? 'late' : 'success'
            ]);
        }

        // --- LOGIKA SCAN PULANG ---
        elseif ($timeNow >= $rule->check_out_start && $timeNow <= $rule->check_out_end) {
            
            if ($attendance->check_out_time) {
                return response()->json([
                    'status' => 'warning',
                    'message' => 'Anda Sudah Absen Pulang Pukul ' . $attendance->check_out_time,
                    'user' => $this->formatUser($student),
                    'sound' => 'warning'
                ]);
            }

            $newStatus = $attendance->status;
            if ($attendance->status == 'Alpha') {
                $newStatus = 'Hadir'; 
            }

            // Update waktu pulang DAN status baru
            $attendance->update([
                'check_out_time' => $timeNow,
                'status' => $newStatus 
            ]);
            // Agar Admin tahu ada siswa yang pulang
            $student->load('classroom'); 
            
            StudentScanned::dispatch([
                'name' => $student->name,
                'avatar' => $student->avatar,
                'status' => 'Pulang', // Status kita set manual jadi 'Pulang'
                'time' => $timeNow,
                'classroom' => $student->classroom ? ($student->classroom->level . ' ' . $student->classroom->name) : 'No Class'
            ]);

            if ($student->phone) {
                $pesan = "*Laporan Kepulangan*\n\n" .
                         "Nama: *{$student->name}*\n" .
                         "Waktu: {$timeNow} WIB\n" .
                         "Status: Sudah Pulang\n\n" .
                         "Hati-hati di jalan.";
                SendWhatsappNotification::dispatch($student->phone, $pesan);
            }

            return response()->json([
                'status' => 'success',
                'message' => 'Sampai Jumpa Besok!',
                'user' => $this->formatUser($student),
                'check_out' => $timeNow,
                'sound' => 'success'
            ]);
        }

        // --- DILUAR JAM ---
        else {
            return response()->json([
                'status' => 'error',
                'message' => 'Belum waktunya Absen Masuk/Pulang.',
                'user' => $this->formatUser($student),
                'sound' => 'error'
            ], 400);
        }
    }

    private function formatUser($user)
    {
        // Pengecekan null safe untuk classroom
        $kelas = $user->classroom ? ($user->classroom->level . ' ' . $user->classroom->name) : 'No Class';
        
        return [
            'name' => $user->name,
            'nis' => $user->nis,
            'kelas' => $kelas,
            'avatar' => $user->avatar ? asset('storage/' . $user->avatar) : "https://ui-avatars.com/api/?name=".urlencode($user->name)."&background=random"
        ];
    }
}