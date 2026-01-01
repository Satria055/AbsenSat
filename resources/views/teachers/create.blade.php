@extends('layouts.app')
@section('title', 'Tambah Guru')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-12">
        <div class="card card-primary card-outline shadow-sm">
            <div class="card-header">
                <h3 class="card-title font-weight-bold">
                    <i class="fas fa-user-plus mr-2"></i> Form Data Guru Baru
                </h3>
            </div>
            
            <form action="{{ route('admin.teachers.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="card-body">
                    <div class="row">
                        
                        {{-- KOLOM KIRI: BIODATA --}}
                        <div class="col-md-6">
                            <h6 class="text-primary font-weight-bold mb-3"><i class="fas fa-id-card mr-1"></i> Identitas Diri</h6>
                            
                            <div class="form-group">
                                <label>NIP <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="fas fa-barcode"></i></span>
                                    </div>
                                    <input type="number" name="nip" class="form-control @error('nip') is-invalid @enderror" 
                                           placeholder="198xxxx..." value="{{ old('nip') }}" required autofocus>
                                    @error('nip') <span class="invalid-feedback">{{ $message }}</span> @enderror
                                </div>
                            </div>

                            <div class="form-group">
                                <label>Nama Lengkap <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="fas fa-user"></i></span>
                                    </div>
                                    <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" 
                                           placeholder="Nama Lengkap + Gelar" value="{{ old('name') }}" required>
                                    @error('name') <span class="invalid-feedback">{{ $message }}</span> @enderror
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Jenis Kelamin <span class="text-danger">*</span></label>
                                        <select name="gender" class="form-control select2" style="width: 100%;">
                                            <option value="L" {{ old('gender') == 'L' ? 'selected' : '' }}>Laki-laki</option>
                                            <option value="P" {{ old('gender') == 'P' ? 'selected' : '' }}>Perempuan</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>No. WhatsApp</label>
                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text"><i class="fab fa-whatsapp"></i></span>
                                            </div>
                                            <input type="text" name="phone" class="form-control" 
                                                   placeholder="0812..." value="{{ old('phone') }}">
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="form-group">
                                <label>Email</label>
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="fas fa-envelope"></i></span>
                                    </div>
                                    <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" 
                                           placeholder="email@sekolah.id" value="{{ old('email') }}">
                                    @error('email') <span class="invalid-feedback">{{ $message }}</span> @enderror
                                </div>
                            </div>
                        </div>

                        {{-- KOLOM KANAN: AKUN & MAPEL --}}
                        <div class="col-md-6 pl-md-4">
                            <h6 class="text-primary font-weight-bold mb-3"><i class="fas fa-key mr-1"></i> Akun & Akademik</h6>

                            <div class="form-group">
                                <label>Password Awal</label>
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="fas fa-lock"></i></span>
                                    </div>
                                    <input type="text" name="password" class="form-control @error('password') is-invalid @enderror" 
                                           value="12345678">
                                </div>
                                <small class="text-muted">Default: 12345678 (Dapat diganti user)</small>
                            </div>

                            <div class="form-group">
                                <label>Mata Pelajaran Ampuan</label>
                                <div class="card bg-light border-0 mb-2">
                                    <div class="card-body p-2" style="max-height: 200px; overflow-y: auto;">
                                        <div class="row">
                                            @foreach($subjects as $subject)
                                            <div class="col-md-6 col-12 mb-1">
                                                <div class="custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input" 
                                                           id="sub_{{ $subject->id }}" name="subjects[]" 
                                                           value="{{ $subject->id }}"
                                                           {{ (collect(old('subjects'))->contains($subject->id)) ? 'checked' : '' }}>
                                                    <label class="custom-control-label" for="sub_{{ $subject->id }}">
                                                        {{ $subject->name }}
                                                    </label>
                                                </div>
                                            </div>
                                            @endforeach
                                        </div>
                                    </div>
                                </div>
                                <small class="text-muted">* Centang mata pelajaran yang diajarkan guru ini.</small>
                            </div>

                            <div class="form-group">
                                <label>Foto Profil</label>
                                <div class="d-flex align-items-start">
                                    <img id="avatarPreview" src="https://ui-avatars.com/api/?name=New+User&background=random" 
                                         alt="Preview" class="img-thumbnail mr-3" style="width: 80px; height: 80px; object-fit: cover;">
                                    <div class="w-100">
                                        <div class="custom-file">
                                            <input type="file" name="avatar" class="custom-file-input" id="avatarInput" accept="image/*">
                                            <label class="custom-file-label" for="avatarInput">Pilih foto...</label>
                                        </div>
                                        <small class="text-muted d-block mt-1">Format: JPG, PNG. Maks: 2MB.</small>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>

                <div class="card-footer bg-light text-right">
                    <a href="{{ route('admin.teachers.index') }}" class="btn btn-default mr-2">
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

@push('scripts')
<script>
    // Preview Image Logic (Tanpa CDN Select2)
    document.getElementById('avatarInput').addEventListener('change', function(e) {
        if (e.target.files && e.target.files[0]) {
            var reader = new FileReader();
            reader.onload = function(e) {
                document.getElementById('avatarPreview').src = e.target.result;
            }
            reader.readAsDataURL(e.target.files[0]);
            
            // Update Label
            var fileName = e.target.files[0].name;
            e.target.nextElementSibling.innerText = fileName;
        }
    });
</script>
@endpush