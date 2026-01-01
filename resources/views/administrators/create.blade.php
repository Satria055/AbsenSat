@extends('layouts.app')
@section('title', 'Tambah Administrator')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-10">
        <div class="card card-primary card-outline shadow-sm">
            <div class="card-header">
                <h3 class="card-title font-weight-bold">
                    <i class="fas fa-user-shield mr-2"></i> Form Admin Baru
                </h3>
            </div>
            
            <form action="{{ route('admin.administrators.store') }}" method="POST">
                @csrf
                <div class="card-body">
                    <div class="row">
                        
                        {{-- KOLOM KIRI: Identitas --}}
                        <div class="col-md-6">
                            <h6 class="text-primary font-weight-bold mb-3"><i class="fas fa-id-card mr-1"></i> Identitas</h6>
                            
                            <div class="form-group">
                                <label>Nama Lengkap <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-user"></i></span></div>
                                    <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" 
                                           placeholder="Contoh: Administrator TU" value="{{ old('name') }}" required autofocus>
                                    @error('name') <span class="invalid-feedback">{{ $message }}</span> @enderror
                                </div>
                            </div>

                            <div class="form-group">
                                <label>Username Login <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-at"></i></span></div>
                                    <input type="text" name="username" class="form-control @error('username') is-invalid @enderror" 
                                           placeholder="admin_tu" value="{{ old('username') }}" required>
                                    @error('username') <span class="invalid-feedback">{{ $message }}</span> @enderror
                                </div>
                                <small class="text-muted">Digunakan untuk login pengganti NIP.</small>
                            </div>
                        </div>

                        {{-- KOLOM KANAN: Akun --}}
                        <div class="col-md-6 pl-md-4">
                            <h6 class="text-primary font-weight-bold mb-3"><i class="fas fa-key mr-1"></i> Keamanan Akun</h6>

                            <div class="form-group">
                                <label>Email <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-envelope"></i></span></div>
                                    <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" 
                                           placeholder="admin@sekolah.id" value="{{ old('email') }}" required>
                                    @error('email') <span class="invalid-feedback">{{ $message }}</span> @enderror
                                </div>
                            </div>

                            <div class="form-group">
                                <label>Password Awal <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-lock"></i></span></div>
                                    <input type="text" name="password" class="form-control @error('password') is-invalid @enderror" 
                                           value="password" required>
                                    @error('password') <span class="invalid-feedback">{{ $message }}</span> @enderror
                                </div>
                                <small class="text-muted">Default: 'password' (Harap segera diganti).</small>
                            </div>
                        </div>

                    </div>
                </div>

                <div class="card-footer bg-light text-right">
                    <a href="{{ route('admin.administrators.index') }}" class="btn btn-default mr-2">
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