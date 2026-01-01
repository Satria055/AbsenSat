@extends('layouts.app')
@section('title', 'Profil Saya')

@section('content')
<div class="row">
    <div class="col-md-3">
        <div class="card card-primary card-outline">
            <div class="card-body box-profile">
                <div class="text-center">
                    @if($user->avatar)
                        <img class="profile-user-img img-fluid img-circle" 
                             src="{{ asset('storage/' . $user->avatar) }}" 
                             style="width:100px; height:100px; object-fit:cover;">
                    @else
                        <img class="profile-user-img img-fluid img-circle" 
                             src="https://ui-avatars.com/api/?name={{ urlencode($user->name) }}">
                    @endif
                </div>
                <h3 class="profile-username text-center">{{ $user->name }}</h3>
                <p class="text-muted text-center">
                    {{ $user->roles->pluck('name')->first() ?? 'User' }}
                </p>
            </div>
        </div>
    </div>

    <div class="col-md-9">
        <div class="card card-primary">
            <div class="card-header">
                <h3 class="card-title">Edit Profil</h3>
            </div>
            
            <form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data">
                @csrf 
                @method('PATCH')
                
                <div class="card-body">
                    
                    <div class="form-group row">
                        <label class="col-sm-3 col-form-label">Nama Lengkap</label>
                        <div class="col-sm-9">
                            <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" 
                                   value="{{ old('name', $user->name) }}">
                            @error('name')
                                <span class="text-danger text-sm">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    <div class="form-group row">
                        <label class="col-sm-3 col-form-label">Email</label>
                        <div class="col-sm-9">
                            <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" 
                                   value="{{ old('email', $user->email) }}">
                            @error('email')
                                <span class="text-danger text-sm">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    <div class="form-group row">
                        <label class="col-sm-3 col-form-label">Ganti Foto</label>
                        <div class="col-sm-9">
                            <div class="custom-file">
                                <input type="file" name="avatar" class="custom-file-input" id="avatarInput">
                                <label class="custom-file-label">Pilih file...</label>
                            </div>
                            <small class="text-muted">Format: JPG, PNG. Max 2MB.</small>
                        </div>
                    </div>

                    <hr>
                    <h5 class="mb-3 text-info"><i class="fas fa-lock"></i> Ganti Password</h5>
                    
                    <div class="form-group row">
                        <label class="col-sm-3 col-form-label">Password Lama</label>
                        <div class="col-sm-9">
                            <input type="password" name="current_password" class="form-control @error('current_password') is-invalid @enderror">
                            <small class="text-muted">Wajib diisi JIKA ingin mengubah password.</small>
                            @error('current_password')
                                <span class="text-danger text-sm">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    <div class="form-group row">
                        <label class="col-sm-3 col-form-label">Password Baru</label>
                        <div class="col-sm-9">
                            <input type="password" name="new_password" class="form-control @error('new_password') is-invalid @enderror">
                            @error('new_password')
                                <span class="text-danger text-sm">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    <div class="form-group row">
                        <label class="col-sm-3 col-form-label">Konfirmasi Password</label>
                        <div class="col-sm-9">
                            <input type="password" name="new_password_confirmation" class="form-control">
                        </div>
                    </div>

                </div>

                <div class="card-footer">
                    <div class="row">
                        <div class="col-sm-9 offset-sm-3">
                            <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                        </div>
                    </div>
                </div>
            </form>
            </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // Script Custom File Input (Agar nama file muncul)
    $(document).ready(function () {
        $('.custom-file-input').on('change', function() {
            let fileName = $(this).val().split('\\').pop();
            $(this).next('.custom-file-label').addClass("selected").html(fileName);
        });
    });
</script>
@endpush