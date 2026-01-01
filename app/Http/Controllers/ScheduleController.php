<?php

namespace App\Http\Controllers;

use App\Models\Schedule;
use App\Models\Classroom;
use App\Models\Subject;
use App\Models\User;
use App\Models\AcademicYear;
use App\Models\StudyPeriod;
use App\Http\Requests\StoreScheduleRequest;
use App\Http\Requests\UpdateScheduleRequest;
use Illuminate\Http\Request;

class ScheduleController extends Controller
{
    public function index(Request $request)
    {
        $activeYear = AcademicYear::where('is_active', true)->first();

        if (!$activeYear) {
            return view('schedules.empty_year');
        }

        $query = Schedule::with(['classroom', 'subject', 'teacher', 'studyPeriod'])
            ->where('academic_year_id', $activeYear->id)
            ->orderByRaw("FIELD(day_of_week, 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu')")
            ->join('study_periods', 'schedules.study_period_id', '=', 'study_periods.id')
            ->orderBy('study_periods.start_time')
            ->select('schedules.*'); 

        if ($request->has('classroom_id') && $request->classroom_id != '') {
            $query->where('classroom_id', $request->classroom_id);
        }

        $schedules = $query->get();
        $classrooms = Classroom::orderBy('level')->orderBy('name')->get();

        return view('schedules.index', compact('schedules', 'activeYear', 'classrooms'));
    }

    public function create()
    {
        $activeAcademicYear = AcademicYear::where('is_active', true)->first();
        $classrooms = Classroom::orderBy('level')->orderBy('name')->get();
        $subjects = Subject::orderBy('name')->get();
        $teachers = User::whereNotNull('nip')->orWhereHas('roles', function($q){
            $q->where('name', 'guru');
        })->orderBy('name')->get();
        $studyPeriods = StudyPeriod::orderBy('start_time')->get();

        return view('schedules.create', compact('activeAcademicYear', 'classrooms', 'subjects', 'teachers', 'studyPeriods'));
    }

    public function store(StoreScheduleRequest $request)
    {
        $activeYear = AcademicYear::where('is_active', true)->first();
        
        if (!$activeYear) {
            return back()->with('error', 'Gagal: Belum ada Tahun Ajaran Aktif!');
        }

        try {
            Schedule::create([
                'academic_year_id' => $activeYear->id,
                'classroom_id'     => $request->classroom_id,
                'subject_id'       => $request->subject_id,
                'user_id'          => $request->user_id,
                'study_period_id'  => $request->study_period_id,
                'day_of_week'      => $request->day_of_week,
                'description'      => $request->description,
            ]);

            // UPDATE REDIRECT
            return redirect()->route('admin.schedules.index')->with('success', 'Jadwal berhasil ditambahkan');

        } catch (\Illuminate\Database\QueryException $e) {
            $errorCode = $e->errorInfo[1];
            if($errorCode == 1062){
                return back()->withInput()->with('error', 'JADWAL BENTROK! Guru tersebut atau Kelas tersebut sudah memiliki jadwal di Hari & Jam yang sama.');
            }
            return back()->withInput()->with('error', 'Terjadi kesalahan database: ' . $e->getMessage());
        }
    }

    public function edit(Schedule $schedule)
    {
        $classrooms = Classroom::orderBy('level')->orderBy('name')->get();
        
        $teachers = User::role('guru')->orderBy('name')->get();
        $currentTeacher = User::with('subjects')->find($schedule->user_id);
        $subjects = $currentTeacher ? $currentTeacher->subjects : [];

        $studyPeriods = StudyPeriod::orderBy('start_time')->get();

        return view('schedules.edit', compact('schedule', 'classrooms', 'subjects', 'teachers', 'studyPeriods'));
    }

    public function update(UpdateScheduleRequest $request, Schedule $schedule)
    {   
        try {
            $schedule->update([
                'classroom_id'     => $request->classroom_id,
                'subject_id'       => $request->subject_id,
                'user_id'          => $request->user_id,
                'study_period_id'  => $request->study_period_id,
                'day_of_week'      => $request->day_of_week,
                'description'      => $request->description,
            ]);

            // UPDATE REDIRECT
            return redirect()->route('admin.schedules.index')->with('success', 'Jadwal berhasil diperbarui');

        } catch (\Illuminate\Database\QueryException $e) {
            $errorCode = $e->errorInfo[1];
            if($errorCode == 1062){
                return back()->withInput()->with('error', 'GAGAL UPDATE: Jadwal Bentrok! Guru atau Kelas sudah terisi di jam tersebut.');
            }
            return back()->withInput()->with('error', 'Terjadi kesalahan database.');
        }
    }

    public function destroy(Schedule $schedule)
    {
        $schedule->delete();
        // UPDATE REDIRECT
        return back()->with('success', 'Jadwal berhasil dihapus');
    }

    // --- API INTERNAL UNTUK AJAX ---

    public function getTeacherSubjects($teacherId)
    {
        $teacher = User::with('subjects')->findOrFail($teacherId);
        return response()->json($teacher->subjects);
    }

    public function checkAvailability(Request $request)
    {
        $day         = $request->day;
        $teacherId   = $request->teacher_id;
        $classroomId = $request->classroom_id;
        $ignoreId    = $request->ignore_id;

        $teacherBusy = Schedule::where('user_id', $teacherId)
            ->where('day_of_week', $day)
            ->when($ignoreId, function($q) use ($ignoreId) {
                $q->where('id', '!=', $ignoreId);
            })
            ->pluck('study_period_id')->toArray();

        $classBusy = Schedule::where('classroom_id', $classroomId)
            ->where('day_of_week', $day)
            ->when($ignoreId, function($q) use ($ignoreId) {
                $q->where('id', '!=', $ignoreId);
            })
            ->pluck('study_period_id')->toArray();

        return response()->json(array_unique(array_merge($teacherBusy, $classBusy)));
    }
}