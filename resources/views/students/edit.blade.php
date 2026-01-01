@extends('layouts.app')
@section('title', 'Edit Siswa')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-12">
        <div class="card card-warning card-outline shadow-sm">
            <div class="card-header">
                <h3 class="card-title font-weight-bold">
                    <i class="fas fa-user-edit mr-2"></i> Edit Data Siswa
                </h3>
            </div>
            
            <form action="{{ route('admin.students.update', $student->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="card-body">
                    <div class="row">
                        
                        {{-- KOLOM KIRI --}}
                        <div class="col-md-6">
                            <h6 class="text-warning font-weight-bold mb-3"><i class="fas fa-university mr-1"></i> Data Akademik</h6>

                            <div class="form-group">
                                <label>NIS</label>
                                <div class="input-group">
                                    <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-id-card"></i></span></div>
                                    <input type="number" name="nis" class="form-control @error('nis') is-invalid @enderror" 
                                           value="{{ old('nis', $student->nis) }}" required>
                                    @error('nis') <span class="invalid-feedback">{{ $message }}</span> @enderror
                                </div>
                            </div>

                            <div class="form-group">
                                <label>Nama Lengkap</label>
                                <div class="input-group">
                                    <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-user"></i></span></div>
                                    <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" 
                                           value="{{ old('name', $student->name) }}" required>
                                    @error('name') <span class="invalid-feedback">{{ $message }}</span> @enderror
                                </div>
                            </div>

                            <div class="form-group">
                                <label>Kelas</label>
                                <select name="classroom_id" class="form-control select2" style="width: 100%;">
                                    <option value="">-- Pilih Kelas --</option>
                                    @foreach($classrooms as $kelas)
                                        <option value="{{ $kelas->id }}" 
                                            {{ old('classroom_id', $student->classroom_id) == $kelas->id ? 'selected' : '' }}>
                                            {{ $kelas->level }} {{ $kelas->major }} {{ $kelas->name }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('classroom_id') <span class="text-danger small">{{ $message }}</span> @enderror
                            </div>

                            <div class="form-group">
                                <label>Jenis Kelamin</label>
                                <select name="gender" class="form-control select2" style="width: 100%;">
                                    <option value="L" {{ $student->gender == 'L' ? 'selected' : '' }}>Laki-laki</option>
                                    <option value="P" {{ $student->gender == 'P' ? 'selected' : '' }}>Perempuan</option>
                                </select>
                            </div>
                        </div>

                        {{-- KOLOM KANAN --}}
                        <div class="col-md-6 pl-md-4">
                            <h6 class="text-warning font-weight-bold mb-3"><i class="fas fa-address-book mr-1"></i> Kontak & Akun</h6>

                            <div class="form-group">
                                <label>No. HP / WhatsApp Ortu</label>
                                <div class="input-group">
                                    <div class="input-group-prepend"><span class="input-group-text"><i class="fab fa-whatsapp"></i></span></div>
                                    <input type="text" name="phone" class="form-control" 
                                           value="{{ old('phone', $student->phone) }}">
                                </div>
                            </div>

                            <div class="form-group">
                                <label>Email</label>
                                <div class="input-group">
                                    <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-envelope"></i></span></div>
                                    <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" 
                                           value="{{ old('email', $student->email) }}">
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

                            <div class="form-group">
                                <label>Foto Siswa</label>
                                <div class="d-flex align-items-start">
                                    @if($student->avatar)
                                        <img id="avatarPreview" src="{{ asset('storage/' . $student->avatar) }}" class="img-thumbnail mr-3" style="width: 80px; height: 80px; object-fit: cover;">
                                    @else
                                        <img id="avatarPreview" src="https://ui-avatars.com/api/?name={{ urlencode($student->name) }}" class="img-thumbnail mr-3" style="width: 80px; height: 80px; object-fit: cover;">
                                    @endif
                                    
                                    <div class="w-100">
                                        <div class="custom-file">
                                            <input type="file" name="avatar" class="custom-file-input" id="avatarInput" accept="image/*">
                                            <label class="custom-file-label" for="avatarInput">Ganti foto...</label>
                                        </div>
                                        <small class="text-muted d-block mt-1">Biarkan kosong jika tidak ingin mengganti.</small>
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
                    <button type="submit" class="btn btn-warning px-4 font-weight-bold">
                        <i class="fas fa-save mr-1"></i> Update Data
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.getElementById('avatarInput').addEventListener('change', function(e) {
        if (e.target.files && e.target.files[0]) {
            var reader = new FileReader();
            reader.onload = function(e) {
                document.getElementById('avatarPreview').src = e.target.result;
            }
            reader.readAsDataURL(e.target.files[0]);
            
            var fileName = e.target.files[0].name;
            e.target.nextElementSibling.innerText = fileName;
        }
    });
</script>
@endpush