@extends('layouts.app')
@section('title', 'Edit Kelas')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        
        @php
            $isAdmin = auth()->user()->hasRole('admin');
            // Style khusus untuk Readonly agar terlihat profesional
            $readonlyStyle = $isAdmin ? '' : 'background-color: #e9ecef; cursor: not-allowed; color: #6c757d;';
        @endphp

        <div class="card {{ $isAdmin ? 'card-warning' : 'card-primary card-outline' }} shadow-sm">
            <div class="card-header">
                <h3 class="card-title font-weight-bold">
                    <i class="fas {{ $isAdmin ? 'fa-edit' : 'fa-user-graduate' }} mr-1"></i>
                    @if($isAdmin) Edit Data Kelas @else Atur Struktur Kelas @endif
                </h3>
            </div>
            
            <form action="{{ route('admin.classrooms.update', $classroom->id) }}" method="POST">
                @csrf @method('PUT')
                <div class="card-body">
                    
                    {{-- INFO ALERT UNTUK GURU --}}
                    @unless($isAdmin)
                    <div class="alert alert-info alert-dismissible fade show">
                        <button type="button" class="close" data-dismiss="alert">×</button>
                        <h5><i class="icon fas fa-info"></i> Info Wali Kelas</h5>
                        Anda hanya diizinkan mengubah <strong>Ketua Kelas</strong>. Data identitas kelas dikunci untuk menjaga konsistensi rapor.
                    </div>
                    @endunless

                    <div class="row">
                        {{-- Kolom Kiri --}}
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Tingkat</label>
                                <input type="text" name="level" 
                                       class="form-control" 
                                       value="{{ old('level', $classroom->level) }}" 
                                       style="{{ $readonlyStyle }}" {{ $isAdmin ? '' : 'readonly' }}>
                            </div>
                        </div>
                        {{-- Kolom Kanan --}}
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Nama Kelas</label>
                                <input type="text" name="name" 
                                       class="form-control" 
                                       value="{{ old('name', $classroom->name) }}" 
                                       style="{{ $readonlyStyle }}" {{ $isAdmin ? '' : 'readonly' }}>
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label>Jurusan</label>
                        <input type="text" name="major" 
                               class="form-control" 
                               value="{{ old('major', $classroom->major) }}"
                               style="{{ $readonlyStyle }}" {{ $isAdmin ? '' : 'readonly' }}> 
                    </div>

                    <div class="form-group">
                        <label>Wali Kelas</label>
                        {{-- Select2 Disabled --}}
                        <select name="teacher_id" class="form-control select2" style="width: 100%;" {{ $isAdmin ? '' : 'disabled' }}>
                            @foreach($teachers as $teacher)
                                <option value="{{ $teacher->id }}" {{ old('teacher_id', $classroom->teacher_id) == $teacher->id ? 'selected' : '' }}>
                                    {{ $teacher->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="dropdown-divider my-4"></div>

                    {{-- AREA AKTIF UNTUK GURU --}}
                    <div class="form-group">
                        <label class="text-primary font-weight-bold" style="font-size: 1.1rem;">
                            <i class="fas fa-crown text-warning mr-1"></i> Ketua Kelas
                        </label>
                        
                        {{-- Select2 Aktif --}}
                        <select name="president_id" class="form-control select2" style="width: 100%;">
                            <option value="">-- Belum Ada Ketua Kelas --</option>
                            @foreach($students as $student)
                                <option value="{{ $student->id }}" {{ old('president_id', $classroom->president_id) == $student->id ? 'selected' : '' }}>
                                    {{ $student->name }} ({{ $student->nis }})
                                </option>
                            @endforeach
                        </select>
                        
                        @if($students->isEmpty())
                            <div class="text-danger small mt-2">
                                <i class="fas fa-exclamation-circle"></i> Belum ada siswa. Tambahkan siswa dulu.
                            </div>
                        @else
                            <small class="text-muted mt-1 d-block">
                                *Pilih satu siswa untuk menjadi Ketua Kelas.
                            </small>
                        @endif
                    </div>

                </div>
                <div class="card-footer bg-light text-right">
                    @if($isAdmin)
                        <a href="{{ route('admin.classrooms.index') }}" class="btn btn-default mr-2">Batal</a>
                    @else
                        <a href="{{ route('admin.classrooms.show', $classroom->id) }}" class="btn btn-default mr-2">Kembali</a>
                    @endif
                    
                    <button type="submit" class="btn btn-primary px-4">
                        <i class="fas fa-save mr-1"></i> Simpan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection