@extends('layouts.app')
@section('title', 'Edit Guru')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-12">
        <div class="card card-warning card-outline shadow-sm">
            <div class="card-header">
                <h3 class="card-title font-weight-bold">
                    <i class="fas fa-user-edit mr-2"></i> Edit Data Guru
                </h3>
            </div>
            
            <form action="{{ route('admin.teachers.update', $teacher->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT') 
                
                <div class="card-body">
                    <div class="row">
                        {{-- KOLOM KIRI --}}
                        <div class="col-md-6">
                            <h6 class="text-warning font-weight-bold mb-3"><i class="fas fa-id-card mr-1"></i> Identitas Diri</h6>

                            <div class="form-group">
                                <label>NIP</label>
                                <div class="input-group">
                                    <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-barcode"></i></span></div>
                                    <input type="number" name="nip" class="form-control @error('nip') is-invalid @enderror" 
                                           value="{{ old('nip', $teacher->nip) }}">
                                    @error('nip') <span class="invalid-feedback">{{ $message }}</span> @enderror
                                </div>
                            </div>

                            <div class="form-group">
                                <label>Nama Lengkap</label>
                                <div class="input-group">
                                    <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-user"></i></span></div>
                                    <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" 
                                           value="{{ old('name', $teacher->name) }}">
                                    @error('name') <span class="invalid-feedback">{{ $message }}</span> @enderror
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Jenis Kelamin</label>
                                        <select name="gender" class="form-control select2" style="width: 100%;">
                                            <option value="L" {{ $teacher->gender == 'L' ? 'selected' : '' }}>Laki-laki</option>
                                            <option value="P" {{ $teacher->gender == 'P' ? 'selected' : '' }}>Perempuan</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>No. WhatsApp</label>
                                        <div class="input-group">
                                            <div class="input-group-prepend"><span class="input-group-text"><i class="fab fa-whatsapp"></i></span></div>
                                            <input type="text" name="phone" class="form-control" value="{{ old('phone', $teacher->phone) }}">
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="form-group">
                                <label>Email</label>
                                <div class="input-group">
                                    <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-envelope"></i></span></div>
                                    <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" 
                                           value="{{ old('email', $teacher->email) }}">
                                    @error('email') <span class="invalid-feedback">{{ $message }}</span> @enderror
                                </div>
                            </div>
                        </div>

                        {{-- KOLOM KANAN --}}
                        <div class="col-md-6 pl-md-4">
                            <h6 class="text-warning font-weight-bold mb-3"><i class="fas fa-key mr-1"></i> Akun & Akademik</h6>

                            <div class="form-group">
                                <label>Password Baru <small class="text-muted">(Opsional)</small></label>
                                <div class="input-group">
                                    <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-lock"></i></span></div>
                                    <input type="password" name="password" class="form-control @error('password') is-invalid @enderror" 
                                           placeholder="Isi jika ingin ganti password">
                                </div>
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
                                                           {{ $teacher->subjects->contains($subject->id) ? 'checked' : '' }}>
                                                    <label class="custom-control-label" for="sub_{{ $subject->id }}">
                                                        {{ $subject->name }}
                                                    </label>
                                                </div>
                                            </div>
                                            @endforeach
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="form-group">
                                <label>Foto Profil</label>
                                <div class="d-flex align-items-start">
                                    @if($teacher->avatar)
                                        <img id="avatarPreview" src="{{ asset('storage/' . $teacher->avatar) }}" 
                                             class="img-thumbnail mr-3" style="width: 80px; height: 80px; object-fit: cover;">
                                    @else
                                        <img id="avatarPreview" src="https://ui-avatars.com/api/?name={{ urlencode($teacher->name) }}" 
                                             class="img-thumbnail mr-3" style="width: 80px; height: 80px; object-fit: cover;">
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
                    <a href="{{ route('admin.teachers.index') }}" class="btn btn-default mr-2">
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