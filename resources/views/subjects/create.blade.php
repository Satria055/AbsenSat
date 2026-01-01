@extends('layouts.app')
@section('title', 'Tambah Mata Pelajaran')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-10">
        <div class="card card-primary card-outline shadow-sm">
            <div class="card-header">
                <h3 class="card-title font-weight-bold">
                    <i class="fas fa-plus-circle mr-2"></i> Form Mata Pelajaran Baru
                </h3>
            </div>
            
            <form action="{{ route('admin.subjects.store') }}" method="POST">
                @csrf
                <div class="card-body">
                    <div class="row">
                        {{-- KOLOM KIRI (Tanpa Border) --}}
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Nama Mapel <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="fas fa-book"></i></span>
                                    </div>
                                    <input type="text" name="name" 
                                           class="form-control @error('name') is-invalid @enderror" 
                                           placeholder="Contoh: Matematika Wajib" 
                                           value="{{ old('name') }}" required autofocus>
                                    @error('name')<span class="invalid-feedback">{{ $message }}</span>@enderror
                                </div>
                            </div>

                            <div class="form-group">
                                <label>Kode Mapel <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="fas fa-barcode"></i></span>
                                    </div>
                                    <input type="text" name="code" 
                                           class="form-control @error('code') is-invalid @enderror" 
                                           placeholder="Contoh: MTK-01" 
                                           value="{{ old('code') }}" required>
                                    @error('code')<span class="invalid-feedback">{{ $message }}</span>@enderror
                                </div>
                                <small class="text-muted">Kode harus unik dan tidak boleh sama.</small>
                            </div>
                        </div>

                        {{-- KOLOM KANAN (Padding Left Ditambah) --}}
                        <div class="col-md-6 pl-md-4">
                            <div class="form-group">
                                <label>Deskripsi (Opsional)</label>
                                <textarea name="description" class="form-control" rows="5" 
                                          placeholder="Tuliskan keterangan singkat tentang mata pelajaran ini...">{{ old('description') }}</textarea>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="card-footer bg-light text-right">
                    <a href="{{ route('admin.subjects.index') }}" class="btn btn-default mr-2">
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