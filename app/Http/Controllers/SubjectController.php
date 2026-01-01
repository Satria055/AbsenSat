<?php

namespace App\Http\Controllers;

use App\Models\Subject;
use App\Http\Requests\StoreSubjectRequest;
use App\Http\Requests\UpdateSubjectRequest;

class SubjectController extends Controller
{
    public function index()
    {
        $subjects = Subject::orderBy('name')->get();
        return view('subjects.index', compact('subjects'));
    }

    public function create()
    {
        return view('subjects.create');
    }

    public function store(StoreSubjectRequest $request)
    {
        Subject::create($request->validated());
        // UPDATE REDIRECT
        return redirect()->route('admin.subjects.index')->with('success', 'Mata Pelajaran berhasil ditambahkan');
    }

    public function edit(Subject $subject)
    {
        return view('subjects.edit', compact('subject'));
    }

    public function update(UpdateSubjectRequest $request, Subject $subject)
    {
        $subject->update($request->validated());
        // UPDATE REDIRECT
        return redirect()->route('admin.subjects.index')->with('success', 'Data berhasil diperbarui');
    }

    public function destroy(Subject $subject)
    {
        try {
            $subject->delete();
            // UPDATE REDIRECT
            return redirect()->route('admin.subjects.index')->with('success', 'Data berhasil dihapus');
        } catch (\Exception $e) {
            return back()->with('error', 'GAGAL: Mata pelajaran ini sudah digunakan di Jadwal Pelajaran.');
        }
    }
}