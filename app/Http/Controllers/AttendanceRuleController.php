<?php

namespace App\Http\Controllers;

use App\Models\AttendanceRule;
use Illuminate\Http\Request;

class AttendanceRuleController extends Controller
{
    public function index()
    {
        // Ambil semua aturan, urutkan berdasarkan Tipe dulu, baru Hari
        $rules = AttendanceRule::orderBy('type')
            ->orderByRaw("FIELD(day_of_week, 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu')")
            ->get();
            
        // Pisahkan collection menjadi dua untuk kemudahan di View
        $rulesSiswa = $rules->where('type', 'siswa');
        $rulesGuru  = $rules->where('type', 'guru');

        return view('attendance_rules.index', compact('rulesSiswa', 'rulesGuru'));
    }

    public function edit(AttendanceRule $attendanceRule)
    {
        return view('attendance_rules.edit', compact('attendanceRule'));
    }

    public function update(Request $request, AttendanceRule $attendanceRule)
    {
        $request->validate([
            'check_in_start'  => 'required',
            'check_in_end'    => 'required|after:check_in_start',
            'late_limit'      => 'required|after:check_in_start',
            'check_out_start' => 'required',
            'check_out_end'   => 'required|after:check_out_start',
        ]);

        $attendanceRule->update($request->all());

        return redirect()->route('admin.attendance-rules.index')
            ->with('success', "Aturan jam untuk hari {$attendanceRule->day_of_week} berhasil diperbarui.");
    }
}