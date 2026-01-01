@extends('layouts.app')
@section('title', 'Edit Administrator')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-10">
        <div class="card card-warning card-outline shadow-sm">
            <div class="card-header">
                <h3 class="card-title font-weight-bold">
                    <i class="fas fa-user-edit mr-2"></i> Edit Data Admin
                </h3>
            </div>
            
            <form action="{{ route('admin.administrators.update', $administrator->id) }}" method="POST">
                @csrf
                @method('PUT')
                
                <div class="card-body">
                    <div class="row">
                        
                        {{-- KOLOM KIRI --}}
                        <div class="col-md-6">
                            <h6 class="text-warning font-weight-bold mb-3"><i class="fas fa-id-card mr-1"></i> Identitas</h6>

                            <div class="form-group">
                                <label>Nama Lengkap</label>
                                <div class="input-group">
                                    <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-user"></i></span></div>
                                    <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" 
                                           value="{{ old('name', $administrator->name) }}" required>
                                    @error('name') <span class="invalid-feedback">{{ $message }}</span> @enderror
                                </div>
                            </div>

                            <div class="form-group">
                                <label>Username</label>
                                <div class="input-group">
                                    <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-at"></i></span></div>
                                    <input type="text" name="username" class="form-control @error('username') is-invalid @enderror" 
                                           value="{{ old('username', $administrator->username) }}" required>
                                    @error('username') <span class="invalid-feedback">{{ $message }}</span> @enderror
                                </div>
                            </div>
                        </div>

                        {{-- KOLOM KANAN --}}
                        <div class="col-md-6 pl-md-4">
                            <h6 class="text-warning font-weight-bold mb-3"><i class="fas fa-key mr-1"></i> Keamanan Akun</h6>

                            <div class="form-group">
                                <label>Email</label>
                                <div class="input-group">
                                    <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-envelope"></i></span></div>
                                    <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" 
                                           value="{{ old('email', $administrator->email) }}" required>
                                    @error('email') <span class="invalid-feedback">{{ $message }}</span> @enderror
                                </div>
                            </div>

                            <div class="form-group">
                                <label>Password Baru <small class="text-muted">(Opsional)</small></label>
                                <div class="input-group">
                                    <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-lock"></i></span></div>
                                    <input type="password" name="password" class="form-control @error('password') is-invalid @enderror" 
                                           placeholder="Isi jika ingin mengganti password">
                                    @error('password') <span class="invalid-feedback">{{ $message }}</span> @enderror
                                </div>
                            </div>
                        </div>

                    </div>
                </div>

                <div class="card-footer bg-light text-right">
                    <a href="{{ route('admin.administrators.index') }}" class="btn btn-default mr-2">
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