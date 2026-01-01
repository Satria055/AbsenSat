<?php

namespace App\Http\Controllers;

use App\Models\StudyPeriod;
use App\Http\Requests\StoreStudyPeriodRequest;
use App\Http\Requests\UpdateStudyPeriodRequest;

class StudyPeriodController extends Controller
{
    public function index()
    {
        $periods = StudyPeriod::orderBy('start_time')->get();
        return view('study_periods.index', compact('periods'));
    }

    public function create()
    {
        return view('study_periods.create');
    }

    public function store(StoreStudyPeriodRequest $request)
    {
        $data = $request->validated();
        $data['is_break'] = $request->has('is_break'); 

        StudyPeriod::create($data);

        // UPDATE REDIRECT
        return redirect()->route('admin.study-periods.index')
            ->with('success', 'Jam Pembelajaran berhasil ditambahkan');
    }

    public function edit(StudyPeriod $studyPeriod)
    {
        return view('study_periods.edit', compact('studyPeriod'));
    }

    public function update(UpdateStudyPeriodRequest $request, StudyPeriod $studyPeriod)
    {
        $data = $request->validated();
        $data['is_break'] = $request->has('is_break');

        $studyPeriod->update($data);

        // UPDATE REDIRECT
        return redirect()->route('admin.study-periods.index')
            ->with('success', 'Data berhasil diperbarui');
    }

    public function destroy(StudyPeriod $studyPeriod)
    {
        $studyPeriod->delete();
        
        // UPDATE REDIRECT
        return redirect()->route('admin.study-periods.index')
            ->with('success', 'Data berhasil dihapus');
    }
}