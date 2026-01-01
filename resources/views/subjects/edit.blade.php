@extends('layouts.app')
@section('title', 'Edit Mata Pelajaran')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-10">
        <div class="card card-warning card-outline shadow-sm">
            <div class="card-header">
                <h3 class="card-title font-weight-bold">
                    <i class="fas fa-edit mr-2"></i> Edit Mata Pelajaran
                </h3>
            </div>
            
            <form action="{{ route('admin.subjects.update', $subject->id) }}" method="POST">
                @csrf @method('PUT')
                
                <div class="card-body">
                    <div class="row">
                        {{-- KOLOM KIRI --}}
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Nama Mapel <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="fas fa-book"></i></span>
                                    </div>
                                    <input type="text" name="name" 
                                           class="form-control @error('name') is-invalid @enderror" 
                                           value="{{ old('name', $subject->name) }}" required>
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
                                           value="{{ old('code', $subject->code) }}" required>
                                    @error('code')<span class="invalid-feedback">{{ $message }}</span>@enderror
                                </div>
                            </div>
                        </div>

                        {{-- KOLOM KANAN --}}
                        <div class="col-md-6 pl-md-4">
                            <div class="form-group">
                                <label>Deskripsi</label>
                                <textarea name="description" class="form-control" rows="5">{{ old('description', $subject->description) }}</textarea>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card-footer bg-light text-right">
                    <a href="{{ route('admin.subjects.index') }}" class="btn btn-default mr-2">
                        <i class="fas fa-times mr-1"></i> Batal
                    </a>
                    <button type="submit" class="btn btn-warning px-4 font-weight-bold">
                        <i class="fas fa-save mr-1"></i> Update Data
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection