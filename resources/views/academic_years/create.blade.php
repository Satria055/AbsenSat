@extends('layouts.app')
@section('title', 'Tambah Tahun Ajaran')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-10">
        <div class="card card-primary card-outline shadow-sm">
            <div class="card-header">
                <h3 class="card-title font-weight-bold">
                    <i class="fas fa-plus-circle mr-2"></i> Form Tahun Ajaran Baru
                </h3>
            </div>
            
            <form action="{{ route('admin.academic-years.store') }}" method="POST">
                @csrf
                <div class="card-body">
                    <div class="row">
                        {{-- KOLOM KIRI: Identitas --}}
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Tahun Ajaran <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="far fa-calendar-alt"></i></span>
                                    </div>
                                    <input type="text" name="name" 
                                           class="form-control @error('name') is-invalid @enderror" 
                                           placeholder="Contoh: 2025/2026" 
                                           value="{{ old('name') }}" required autofocus>
                                    @error('name') <span class="invalid-feedback">{{ $message }}</span> @enderror
                                </div>
                                <small class="text-muted">Gunakan format 4 digit tahun (YYYY/YYYY).</small>
                            </div>

                            <div class="form-group">
                                <label>Semester <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="fas fa-adjust"></i></span>
                                    </div>
                                    <select name="semester" class="form-control @error('semester') is-invalid @enderror" required>
                                        <option value="odd" {{ old('semester') == 'odd' ? 'selected' : '' }}>Ganjil (Semester 1)</option>
                                        <option value="even" {{ old('semester') == 'even' ? 'selected' : '' }}>Genap (Semester 2)</option>
                                    </select>
                                    @error('semester') <span class="invalid-feedback">{{ $message }}</span> @enderror
                                </div>
                            </div>
                        </div>

                        {{-- KOLOM KANAN: Periode Tanggal --}}
                        <div class="col-md-6 pl-md-4">
                            <div class="form-group">
                                <label>Tanggal Mulai <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="fas fa-calendar-day"></i></span>
                                    </div>
                                    <input type="date" name="start_date" 
                                           class="form-control @error('start_date') is-invalid @enderror" 
                                           value="{{ old('start_date') }}" required>
                                    @error('start_date') <span class="invalid-feedback">{{ $message }}</span> @enderror
                                </div>
                            </div>

                            <div class="form-group">
                                <label>Tanggal Selesai <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="fas fa-calendar-check"></i></span>
                                    </div>
                                    <input type="date" name="end_date" 
                                           class="form-control @error('end_date') is-invalid @enderror" 
                                           value="{{ old('end_date') }}" required>
                                    @error('end_date') <span class="invalid-feedback">{{ $message }}</span> @enderror
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="card-footer bg-light text-right">
                    <a href="{{ route('admin.academic-years.index') }}" class="btn btn-default mr-2">
                        <i class="fas fa-times mr-1"></i> Batal
                    </a>
                    <button type="submit" class="btn btn-primary px-4">
                        <i class="fas fa-save mr-1"></i> Simpan Data
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection