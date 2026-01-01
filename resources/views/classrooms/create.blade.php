@extends('layouts.app')
@section('title', 'Tambah Kelas')

@section('content')
<div class="row">
    <div class="col-md-6">
        <div class="card card-primary">
            <div class="card-header"><h3 class="card-title">Form Kelas Baru</h3></div>
            <form action="{{ route('admin.classrooms.store') }}" method="POST">
                @csrf
                <div class="card-body">
                    <div class="form-group">
                        <label>Tingkat</label>
                        <input type="text" 
                               name="level" 
                               class="form-control @error('level') is-invalid @enderror" 
                               placeholder="Contoh: 10, 11, 12 atau X, XI, XII" 
                               value="{{ old('level') }}" 
                               required>
                        @error('level')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label>Nama Kelas</label>
                        <input type="text" 
                               name="name" 
                               class="form-control @error('name') is-invalid @enderror" 
                               placeholder="Contoh: XII RPL 1" 
                               value="{{ old('name') }}" 
                               required>
                        @error('name')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label>Jurusan <small class="text-muted">(Opsional)</small></label>
                        <input type="text" 
                            name="major" 
                            class="form-control @error('major') is-invalid @enderror" 
                            placeholder="Kosongkan jika SMP / SD" 
                            value="{{ old('major') }}"> @error('major')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>
                </div>
                <div class="card-footer">
                    <button type="submit" class="btn btn-primary">Simpan</button>
                    <a href="{{ route('admin.classrooms.index') }}" class="btn btn-default">Batal</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection