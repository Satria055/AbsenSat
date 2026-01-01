<?php

namespace App\Http\Controllers;

use App\Models\AcademicYear;
use App\Http\Requests\StoreAcademicYearRequest;
use App\Http\Requests\UpdateAcademicYearRequest;
use Illuminate\Http\Request;

class AcademicYearController extends Controller
{
    public function index()
    {
        $years = AcademicYear::orderBy('name', 'desc')->orderBy('semester', 'desc')->get();
        return view('academic_years.index', compact('years'));
    }

    public function create()
    {
        return view('academic_years.create');
    }

    public function store(StoreAcademicYearRequest $request)
    {
        AcademicYear::create($request->validated());

        // UPDATE REDIRECT
        return redirect()->route('admin.academic-years.index')
            ->with('success', 'Tahun Ajaran berhasil ditambahkan');
    }

    public function edit(AcademicYear $academicYear)
    {
        return view('academic_years.edit', compact('academicYear'));
    }

    public function update(UpdateAcademicYearRequest $request, AcademicYear $academicYear)
    {
        $academicYear->update($request->validated());

        // UPDATE REDIRECT
        return redirect()->route('admin.academic-years.index')
            ->with('success', 'Data berhasil diperbarui');
    }

    public function destroy(AcademicYear $academicYear)
    {
        if ($academicYear->is_active) {
            return back()->with('error', 'Tidak bisa menghapus Tahun Ajaran yang sedang AKTIF!');
        }

        $academicYear->delete();
        
        // UPDATE REDIRECT
        return redirect()->route('admin.academic-years.index')
            ->with('success', 'Data berhasil dihapus');
    }

    public function activate($id)
    {
        $year = AcademicYear::findOrFail($id);

        AcademicYear::where('id', '!=', $id)->update(['is_active' => false]);
        $year->update(['is_active' => true]);

        // UPDATE REDIRECT
        return redirect()->route('admin.academic-years.index')
            ->with('success', "Tahun Ajaran {$year->name} Semester {$year->semester} kini AKTIF.");
    }
}