@extends('layouts.app')
@section('title', 'Tambah Siswa')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-12">
        <div class="card card-primary card-outline shadow-sm">
            <div class="card-header">
                <h3 class="card-title font-weight-bold">
                    <i class="fas fa-user-graduate mr-2"></i> Form Data Siswa Baru
                </h3>
            </div>
            
            <form action="{{ route('admin.students.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="card-body">
                    <div class="row">
                        
                        {{-- KOLOM KIRI: DATA AKADEMIK --}}
                        <div class="col-md-6">
                            <h6 class="text-primary font-weight-bold mb-3"><i class="fas fa-university mr-1"></i> Data Akademik</h6>
                            
                            <div class="form-group">
                                <label>NIS <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-id-card"></i></span></div>
                                    <input type="number" name="nis" class="form-control @error('nis') is-invalid @enderror" 
                                           placeholder="Contoh: 2025001" value="{{ old('nis') }}" required autofocus>
                                    @error('nis') <span class="invalid-feedback">{{ $message }}</span> @enderror
                                </div>
                            </div>

                            <div class="form-group">
                                <label>Nama Lengkap <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-user"></i></span></div>
                                    <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" 
                                           placeholder="Nama Siswa Sesuai Ijazah" value="{{ old('name') }}" required>
                                    @error('name') <span class="invalid-feedback">{{ $message }}</span> @enderror
                                </div>
                            </div>

                            <div class="form-group">
                                <label>Kelas <span class="text-danger">*</span></label>
                                <select name="classroom_id" class="form-control select2 @error('classroom_id') is-invalid @enderror" style="width: 100%;">
                                    <option value="">-- Pilih Kelas --</option>
                                    @foreach($classrooms as $kelas)
                                        <option value="{{ $kelas->id }}" {{ old('classroom_id') == $kelas->id ? 'selected' : '' }}>
                                            {{ $kelas->level }} {{ $kelas->major }} {{ $kelas->name }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('classroom_id') <span class="invalid-feedback">{{ $message }}</span> @enderror
                            </div>

                            <div class="form-group">
                                <label>Jenis Kelamin <span class="text-danger">*</span></label>
                                <select name="gender" class="form-control select2" style="width: 100%;">
                                    <option value="L" {{ old('gender') == 'L' ? 'selected' : '' }}>Laki-laki</option>
                                    <option value="P" {{ old('gender') == 'P' ? 'selected' : '' }}>Perempuan</option>
                                </select>
                            </div>
                        </div>

                        {{-- KOLOM KANAN: KONTAK & AKUN --}}
                        <div class="col-md-6 pl-md-4">
                            <h6 class="text-primary font-weight-bold mb-3"><i class="fas fa-address-book mr-1"></i> Kontak & Akun</h6>

                            <div class="form-group">
                                <label>No. HP / WhatsApp Ortu</label>
                                <div class="input-group">
                                    <div class="input-group-prepend"><span class="input-group-text"><i class="fab fa-whatsapp"></i></span></div>
                                    <input type="text" name="phone" class="form-control" 
                                           placeholder="0812..." value="{{ old('phone') }}">
                                </div>
                            </div>

                            <div class="form-group">
                                <label>Email (Opsional)</label>
                                <div class="input-group">
                                    <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-envelope"></i></span></div>
                                    <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" 
                                           value="{{ old('email') }}" placeholder="siswa@sekolah.sch.id">
                                    @error('email') <span class="invalid-feedback">{{ $message }}</span> @enderror
                                </div>
                            </div>

                            <div class="form-group">
                                <label>Password Awal</label>
                                <div class="input-group">
                                    <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-lock"></i></span></div>
                                    <input type="text" name="password" class="form-control" value="12345678">
                                </div>
                                <small class="text-muted">Default: 12345678 (Bisa diganti siswa nanti)</small>
                            </div>

                            <div class="form-group">
                                <label>Foto Siswa</label>
                                <div class="d-flex align-items-start">
                                    <img id="avatarPreview" src="https://ui-avatars.com/api/?name=Siswa+Baru&background=random" 
                                         class="img-thumbnail mr-3" style="width: 80px; height: 80px; object-fit: cover;">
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
                    <a href="{{ route('admin.students.index') }}" class="btn btn-default mr-2">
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
    // Preview Image Logic
    document.getElementById('avatarInput').addEventListener('change', function(e) {
        if (e.target.files && e.target.files[0]) {
            var reader = new FileReader();
            reader.onload = function(e) {
                document.getElementById('avatarPreview').src = e.target.result;
            }
            reader.readAsDataURL(e.target.files[0]);
            
            // Update Label Custom File
            var fileName = e.target.files[0].name;
            e.target.nextElementSibling.innerText = fileName;
        }
    });
</script>
@endpush