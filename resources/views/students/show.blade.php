@extends('layouts.app')
@section('title', 'Profil Siswa')

@section('content')
<div class="row">
    {{-- KOLOM KIRI: Profil --}}
    <div class="col-md-3">
        <div class="mb-3">
            <a href="{{ route('admin.students.index') }}" class="btn btn-secondary btn-sm shadow-sm">
                <i class="fas fa-arrow-left mr-1"></i> Kembali
            </a>
        </div>

        <div class="card card-primary card-outline shadow-sm">
            <div class="card-body box-profile">
                <div class="text-center mb-3">
                    @if($student->avatar)
                        <img class="profile-user-img img-fluid img-circle shadow-sm"
                             src="{{ asset('storage/' . $student->avatar) }}"
                             alt="Foto Profil"
                             style="width: 100px; height: 100px; object-fit: cover;">
                    @else
                        <img class="profile-user-img img-fluid img-circle shadow-sm"
                             src="https://ui-avatars.com/api/?name={{ urlencode($student->name) }}&background=random"
                             alt="Foto Profil">
                    @endif
                </div>

                <h3 class="profile-username text-center font-weight-bold">{{ $student->name }}</h3>
                <p class="text-muted text-center">{{ $student->nis }}</p>

                <ul class="list-group list-group-unbordered mb-3">
                    <li class="list-group-item">
                        <b>Kelas</b> 
                        <a class="float-right">
                            @if($student->classroom)
                                <span class="badge badge-info">{{ $student->classroom->level }} {{ $student->classroom->name }}</span>
                            @else
                                <span class="badge badge-danger">Belum ada</span>
                            @endif
                        </a>
                    </li>
                    <li class="list-group-item">
                        <b>Wali Kelas</b> 
                        <a class="float-right text-truncate text-dark small" style="max-width: 130px;">
                            {{ $student->classroom->homeroomTeacher->name ?? '-' }}
                        </a>
                    </li>
                    <li class="list-group-item">
                        <b>Status</b> 
                        <a class="float-right">
                            <span class="badge badge-{{ $student->is_active ? 'success' : 'secondary' }}">
                                {{ $student->is_active ? 'Aktif' : 'Nonaktif' }}
                            </span>
                        </a>
                    </li>
                </ul>
                
                @role('admin')
                <a href="{{ route('admin.students.edit', $student->id) }}" class="btn btn-warning btn-block mb-2 shadow-sm font-weight-bold">
                    <i class="fas fa-edit mr-1"></i> Edit Profil
                </a>
                @endrole

                <div class="row">
                    @role('admin')
                    <div class="col-6">
                        <form action="{{ route('admin.students.generate-qr', $student->id) }}" method="POST">
                            @csrf @method('PATCH')
                            <button type="submit" class="btn btn-default btn-block btn-sm shadow-sm" onclick="return confirm('Generate ulang QR?')">
                                <i class="fas fa-sync-alt mr-1"></i> Reset
                            </button>
                        </form>
                    </div>
                    @endrole

                    <div class="{{ auth()->user()->hasRole('admin') ? 'col-6' : 'col-12' }}">
                        <a href="{{ route('admin.students.print-card', $student->id) }}" target="_blank" class="btn btn-info btn-block btn-sm shadow-sm">
                            <i class="fas fa-id-card mr-1"></i> ID Card
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <div class="card card-primary shadow-sm">
            <div class="card-header">
                <h3 class="card-title">Info Kontak</h3>
            </div>
            <div class="card-body">
                <strong><i class="fab fa-whatsapp mr-1 text-success"></i> Kontak Ortu</strong>
                <p class="text-muted">{{ $student->phone ?? '-' }}</p>
                <hr>
                <strong><i class="fas fa-venus-mars mr-1 text-primary"></i> Jenis Kelamin</strong>
                <p class="text-muted">{{ $student->gender == 'L' ? 'Laki-laki' : 'Perempuan' }}</p>
                <hr>
                <strong><i class="fas fa-envelope mr-1 text-primary"></i> Email</strong>
                <p class="text-muted">{{ $student->email ?? '-' }}</p>
            </div>
        </div>
    </div>

    {{-- KOLOM KANAN: Tab Detail --}}
    <div class="col-md-9">
        <div class="card shadow-sm card-primary card-outline card-outline-tabs">
            <div class="card-header p-0 border-bottom-0">
                <ul class="nav nav-tabs" role="tablist">
                    <li class="nav-item"><a class="nav-link active" href="#jadwal" data-toggle="tab"><i class="fas fa-calendar-alt mr-1"></i> Jadwal</a></li>
                    <li class="nav-item"><a class="nav-link" href="#absensi" data-toggle="tab"><i class="fas fa-history mr-1"></i> Absensi</a></li>
                    <li class="nav-item"><a class="nav-link" href="#lampiran" data-toggle="tab"><i class="fas fa-folder-open mr-1"></i> Dokumen</a></li>
                </ul>
            </div>
            <div class="card-body">
                <div class="tab-content">
                    
                    {{-- JADWAL --}}
                    <div class="active tab-pane fade show" id="jadwal">
                        @if($student->classroom && $student->classroom->schedules->isNotEmpty())
                            <div class="row">
                                @php $days = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu']; $schedules = $student->classroom->schedules->groupBy('day_of_week'); @endphp
                                @foreach($days as $day)
                                    <div class="col-md-6 mb-3">
                                        <div class="card h-100 border-left-info shadow-sm">
                                            <div class="card-header bg-light py-2">
                                                <h3 class="card-title font-weight-bold" style="font-size:1rem;">{{ $day }}</h3>
                                            </div>
                                            <div class="card-body p-0">
                                                <table class="table table-sm table-striped mb-0">
                                                    @if(isset($schedules[$day]))
                                                        @foreach($schedules[$day]->sortBy('studyPeriod.start_time') as $sched)
                                                        <tr>
                                                            <td class="text-center" width="30%"><span class="badge badge-light border">{{ \Carbon\Carbon::parse($sched->studyPeriod->start_time)->format('H:i') }}</span></td>
                                                            <td><strong class="text-dark">{{ $sched->subject->name }}</strong><br><small class="text-muted">{{ $sched->teacher->name }}</small></td>
                                                        </tr>
                                                        @endforeach
                                                    @else
                                                        <tr><td colspan="2" class="text-center text-muted small py-3">- Kosong -</td></tr>
                                                    @endif
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <div class="alert alert-light text-center border text-muted py-4">Belum ada jadwal pelajaran.</div>
                        @endif
                    </div>

                    {{-- ABSENSI --}}
                    <div class="tab-pane fade" id="absensi">
                        <div class="text-center py-5 text-muted">
                            <i class="fas fa-clock fa-3x mb-3 text-black-50"></i>
                            <p>Riwayat absensi siswa akan muncul di sini.</p>
                        </div>
                    </div>

                    {{-- DOKUMEN --}}
                    <div class="tab-pane fade" id="lampiran">
                        <div class="d-flex justify-content-between mb-3 align-items-center">
                            <h5 class="mb-0">Arsip Dokumen</h5>
                            <button class="btn btn-primary btn-sm shadow-sm" data-toggle="modal" data-target="#modalUpload">
                                <i class="fas fa-upload mr-1"></i> Upload
                            </button>
                        </div>
                        <table class="table table-striped table-hover">
                            <thead>
                                <tr><th>Jenis</th><th>File</th><th>Ket</th><th class="text-center">Aksi</th></tr>
                            </thead>
                            <tbody>
                                @forelse($student->attachments as $file)
                                <tr>
                                    <td><span class="badge badge-info">{{ $file->file_type }}</span></td>
                                    <td><a href="{{ asset('storage/' . $file->file_path) }}" target="_blank" class="font-weight-bold"><i class="fas fa-file-alt mr-1"></i> {{ $file->file_name }}</a></td>
                                    <td>{{ $file->description ?? '-' }}</td>
                                    <td class="text-center">
                                        @role('admin')
                                        <form action="{{ route('admin.students.attachment.destroy', $file->id) }}" method="POST" class="delete-form">
                                            @csrf @method('DELETE')
                                            <button class="btn btn-xs btn-danger"><i class="fas fa-trash"></i></button>
                                        </form>
                                        @endrole
                                    </td>
                                </tr>
                                @empty
                                <tr><td colspan="4" class="text-center text-muted py-4">Belum ada dokumen.</td></tr>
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
                <form action="{{ route('admin.students.attachment.store', $student->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="modal-body">
                        <div class="form-group">
                            <label>Jenis Dokumen <span class="text-danger">*</span></label>
                            <select name="file_type" class="form-control" required>
                                <option value="KTP">KTP / KIA</option>
                                <option value="Akta">Akta Kelahiran</option>
                                <option value="KK">Kartu Keluarga</option>
                                <option value="Ijazah">Ijazah</option>
                                <option value="Rapor">Scan Rapor</option>
                                <option value="Lainnya">Lainnya</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>File <span class="text-danger">*</span></label>
                            <div class="custom-file">
                                <input type="file" name="file" class="custom-file-input" id="docFile" required>
                                <label class="custom-file-label" for="docFile">Pilih file...</label>
                            </div>
                        </div>
                        <div class="form-group">
                            <label>Keterangan</label>
                            <input type="text" name="description" class="form-control">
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
    $('.custom-file-input').on('change', function() {
        let fileName = $(this).val().split('\\').pop();
        $(this).next('.custom-file-label').addClass("selected").html(fileName);
    });
</script>
@endpush