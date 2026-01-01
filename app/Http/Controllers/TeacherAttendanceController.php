<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\GateAttendance;
use App\Models\AttendanceRule;
use App\Models\SchoolProfile;
use Carbon\Carbon;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class TeacherAttendanceController extends Controller
{
    // Halaman Absen
    public function create()
    {
        $school = SchoolProfile::first();
        // Jika lokasi belum disetting, tolak
        if(!$school->latitude || !$school->longitude) {
            return back()->with('error', 'Lokasi sekolah belum disetting oleh Admin.');
        }
        return view('teacher_attendance.create', compact('school'));
    }

    // Proses Simpan Absen
    public function store(Request $request)
    {
        $request->validate([
            'latitude'  => 'required',
            'longitude' => 'required',
            'photo'     => 'required', // Base64 string
        ]);

        $school = SchoolProfile::first();
        $user   = auth()->user();
        
        // 1. HITUNG JARAK (Haversine Formula)
        $distance = $this->calculateDistance(
            $request->latitude, $request->longitude,
            $school->latitude, $school->longitude
        );

        if ($distance > $school->radius_meter) {
            return back()->with('error', "Gagal! Jarak Anda: " . round($distance) . " meter. (Radius Sekolah: " . $school->radius_meter . "m). Posisi Anda: " . $request->latitude . "," . $request->longitude);
        }

        // 2. SIMPAN FOTO SELFIE
        // Decode Base64 Image
        $image = $request->photo;  // data:image/png;base64,iVBORw0KGgo...
        $image = str_replace('data:image/png;base64,', '', $image);
        $image = str_replace(' ', '+', $image);
        $imageName = 'attendance/' . $user->id . '_' . time() . '.png';
        
        Storage::disk('public')->put($imageName, base64_decode($image));

        // 3. TENTUKAN STATUS JAM (Masuk/Pulang/Telat)
        // (Sederhananya kita pakai logika AttendanceRule yg sudah ada)
        $now = Carbon::now();
        $today = $now->format('Y-m-d');
        $timeNow = $now->format('H:i:s');
        
        $dayMap = ['Monday'=>'Senin','Tuesday'=>'Selasa','Wednesday'=>'Rabu','Thursday'=>'Kamis','Friday'=>'Jumat','Saturday'=>'Sabtu','Sunday'=>'Minggu'];
        $dayName = $dayMap[$now->format('l')];

        $rule = AttendanceRule::where('type', 'siswa') // Atau buat tipe 'guru' nanti
                ->where('day_of_week', $dayName)->first();

        // Cek Log Harian
        $attendance = GateAttendance::firstOrCreate(
            ['user_id' => $user->id, 'date' => $today]
        );

        // Logic Update (Mirip GateScannerController)
        if (!$attendance->check_in_time) {
            // ABSEN MASUK
            $status = ($rule && $timeNow > $rule->late_limit) ? 'Terlambat' : 'Hadir';
            
            $attendance->update([
                'check_in_time' => $timeNow,
                'status'        => $status,
                'photo_path'    => $imageName,
                'coordinates'   => $request->latitude . ',' . $request->longitude,
                'distance_meter'=> $distance,
                'device_info'   => 'Mobile/Web Browser'
            ]);
            $msg = "Absen Masuk Berhasil!";
        } else {
            // ABSEN PULANG
            $attendance->update([
                'check_out_time' => $timeNow,
                // Bisa update foto pulang jika mau (tapi struktur DB kita cuma 1 foto saat ini)
            ]);
            $msg = "Absen Pulang Berhasil!";
        }

        return redirect()->route('dashboard')->with('success', $msg);
    }

    // Fungsi Matematika Hitung Jarak (Haversine)
    private function calculateDistance($lat1, $lon1, $lat2, $lon2) {
        $earthRadius = 6371000; // Meter
        
        $dLat = deg2rad($lat2 - $lat1);
        $dLon = deg2rad($lon2 - $lon1);
        
        $a = sin($dLat/2) * sin($dLat/2) +
             cos(deg2rad($lat1)) * cos(deg2rad($lat2)) *
             sin($dLon/2) * sin($dLon/2);
             
        $c = 2 * atan2(sqrt($a), sqrt(1-$a));
        
        return $earthRadius * $c;
    }
}