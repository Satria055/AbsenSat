@extends('layouts.app')
@section('title', 'Profil Guru')

@section('content')
<div class="row">
    {{-- KOLOM KIRI --}}
    <div class="col-md-3">
        <div class="mb-3">
            <a href="{{ route('admin.teachers.index') }}" class="btn btn-secondary btn-sm shadow-sm">
                <i class="fas fa-arrow-left mr-1"></i> Kembali
            </a>
        </div>
        
        <div class="card card-primary card-outline shadow-sm">
            <div class="card-body box-profile">
                <div class="text-center mb-3">
                    @if($teacher->avatar)
                        <img class="profile-user-img img-fluid img-circle elevation-2"
                             src="{{ asset('storage/' . $teacher->avatar) }}"
                             alt="Avatar" style="width:100px; height:100px; object-fit:cover;">
                    @else
                        <img class="profile-user-img img-fluid img-circle elevation-2"
                             src="https://ui-avatars.com/api/?name={{ urlencode($teacher->name) }}"
                             alt="Avatar">
                    @endif
                </div>

                <h3 class="profile-username text-center font-weight-bold">{{ $teacher->name }}</h3>
                <p class="text-muted text-center mb-4">{{ $teacher->nip ?? 'Non-NIP' }}</p>

                <ul class="list-group list-group-unbordered mb-3">
                    <li class="list-group-item">
                        <b>Total Jam</b> <a class="float-right badge badge-primary">{{ $teacher->teachingSchedules->count() }} Sesi</a>
                    </li>
                    <li class="list-group-item">
                        <b>Status</b> 
                        <a class="float-right">
                            <span class="badge badge-{{ $teacher->is_active ? 'success' : 'danger' }}">
                                {{ $teacher->is_active ? 'Aktif' : 'Nonaktif' }}
                            </span>
                        </a>
                    </li>
                </ul>

                <a href="{{ route('admin.teachers.edit', $teacher->id) }}" class="btn btn-warning btn-block shadow-sm font-weight-bold">
                    <i class="fas fa-edit mr-1"></i> Edit Profil
                </a>
            </div>
        </div>

        <div class="card card-primary shadow-sm">
            <div class="card-header">
                <h3 class="card-title">Informasi</h3>
            </div>
            <div class="card-body">
                <strong><i class="fas fa-book mr-1 text-primary"></i> Mapel Ampuan</strong>
                <div class="mt-1">
                    @forelse($teacher->subjects as $subject)
                        <span class="badge badge-light border mb-1">{{ $subject->name }}</span>
                    @empty
                        <span class="text-muted small">- Tidak ada mapel -</span>
                    @endforelse
                </div>
                <hr>

                <strong><i class="fab fa-whatsapp mr-1 text-success"></i> Kontak</strong>
                <p class="text-muted">{{ $teacher->phone ?? '-' }}</p>
                <hr>
                
                <strong><i class="fas fa-envelope mr-1 text-primary"></i> Email</strong>
                <p class="text-muted">{{ $teacher->email }}</p>
            </div>
        </div>
    </div>

    {{-- KOLOM KANAN --}}
    <div class="col-md-9">
        <div class="card card-primary card-outline card-outline-tabs shadow-sm">
            <div class="card-header p-0 border-bottom-0">
                <ul class="nav nav-tabs" role="tablist">
                    <li class="nav-item"><a class="nav-link active" href="#jadwal" data-toggle="tab"><i class="fas fa-calendar-alt mr-1"></i> Jadwal Mengajar</a></li>
                    <li class="nav-item"><a class="nav-link" href="#absensi" data-toggle="tab"><i class="fas fa-history mr-1"></i> Riwayat Absensi</a></li>
                    <li class="nav-item"><a class="nav-link" href="#lampiran" data-toggle="tab"><i class="fas fa-folder-open mr-1"></i> Dokumen</a></li>
                </ul>
            </div>
            <div class="card-body">
                <div class="tab-content">
                    
                    {{-- TAB JADWAL --}}
                    <div class="active tab-pane fade show" id="jadwal">
                        <div class="row">
                            @foreach($days as $day)
                                <div class="col-md-6 mb-3">
                                    <div class="card h-100 border-left-primary shadow-sm">
                                        <div class="card-header bg-light py-2">
                                            <h3 class="card-title font-weight-bold" style="font-size: 1rem;">{{ $day }}</h3>
                                        </div>
                                        <div class="card-body p-0">
                                            <table class="table table-sm table-striped mb-0">
                                                <tbody>
                                                    @if(isset($schedules[$day]))
                                                        @foreach($schedules[$day] as $sched)
                                                        <tr>
                                                            <td class="text-center align-middle" width="30%">
                                                                <span class="badge badge-info">
                                                                    {{ \Carbon\Carbon::parse($sched->studyPeriod->start_time)->format('H:i') }}
                                                                </span>
                                                            </td>
                                                            <td class="align-middle">
                                                                <strong>{{ $sched->classroom->level }} {{ $sched->classroom->name }}</strong><br>
                                                                <small class="text-muted">{{ $sched->subject->name }}</small>
                                                            </td>
                                                        </tr>
                                                        @endforeach
                                                    @else
                                                        <tr><td colspan="2" class="text-center text-muted small py-3">- Tidak ada jadwal -</td></tr>
                                                    @endif
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    {{-- TAB ABSENSI --}}
                    <div class="tab-pane fade" id="absensi">
                        <div class="text-center py-5 text-muted">
                            <i class="fas fa-clock fa-3x mb-3 text-black-50"></i><br>
                            <p>Fitur Riwayat Absensi Harian Guru akan muncul di sini.</p>
                        </div>
                    </div>

                    {{-- TAB DOKUMEN --}}
                    <div class="tab-pane fade" id="lampiran">
                        <div class="d-flex justify-content-between mb-3 align-items-center">
                            <h5 class="mb-0">Arsip Kepegawaian</h5>
                            <button class="btn btn-primary btn-sm shadow-sm" data-toggle="modal" data-target="#modalUpload">
                                <i class="fas fa-upload mr-1"></i> Upload Baru
                            </button>
                        </div>

                        <table class="table table-striped table-hover">
                            <thead class="bg-light">
                                <tr>
                                    <th>Jenis</th>
                                    <th>Nama File</th>
                                    <th>Keterangan</th>
                                    <th width="100" class="text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($teacher->attachments as $file)
                                <tr>
                                    <td><span class="badge badge-info">{{ $file->file_type }}</span></td>
                                    <td>
                                        <a href="{{ asset('storage/' . $file->file_path) }}" target="_blank" class="font-weight-bold text-dark">
                                            <i class="fas fa-file-alt mr-1 text-primary"></i> {{ $file->file_name }}
                                        </a>
                                    </td>
                                    <td>{{ $file->description ?? '-' }}</td>
                                    <td class="text-center">
                                        <form action="{{ route('admin.teachers.attachment.destroy', $file->id) }}" method="POST" class="delete-form">
                                            @csrf @method('DELETE')
                                            <button class="btn btn-xs btn-danger" title="Hapus"><i class="fas fa-trash"></i></button>
                                        </form>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="4" class="text-center text-muted py-4">Belum ada dokumen yang diupload.</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                </div>
            </div>
        </div>
    </div>

    {{-- MODAL UPLOAD --}}
    <div class="modal fade" id="modalUpload">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title"><i class="fas fa-upload mr-2"></i> Upload Dokumen</h5>
                    <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
                </div>
                <form action="{{ route('admin.teachers.attachment.store', $teacher->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="modal-body">
                        <div class="form-group">
                            <label>Jenis Dokumen <span class="text-danger">*</span></label>
                            <select name="file_type" class="form-control" required>
                                <option value="KTP">KTP</option>
                                <option value="Ijazah">Ijazah Terakhir</option>
                                <option value="SK">SK Pengangkatan</option>
                                <option value="Sertifikat">Sertifikat Pendidik</option>
                                <option value="NPWP">NPWP</option>
                                <option value="Lainnya">Lainnya</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>File <span class="text-danger">*</span></label>
                            <div class="custom-file">
                                <input type="file" name="file" class="custom-file-input" id="docFile" required accept=".jpg,.jpeg,.png,.pdf,.doc,.docx">
                                <label class="custom-file-label" for="docFile">Pilih file...</label>
                            </div>
                            <small class="text-muted">Format: PDF, JPG, Word. Maksimal 5MB.</small>
                        </div>
                        <div class="form-group">
                            <label>Keterangan (Opsional)</label>
                            <input type="text" name="description" class="form-control" placeholder="Contoh: Tahun 2024">
                        </div>
                    </div>
                    <div class="modal-footer bg-light">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary">Upload</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // Update Label Input File
    $('.custom-file-input').on('change', function() {
        let fileName = $(this).val().split('\\').pop();
        $(this).next('.custom-file-label').addClass("selected").html(fileName);
    });
</script>
@endpush