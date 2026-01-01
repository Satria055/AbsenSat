@extends('layouts.app')
@section('title', 'Detail Kelas ' . $classroom->name)

@section('content')
<div class="row">
    <div class="col-md-3">
        <div class="mb-3">
            <a href="{{ route('admin.classrooms.index') }}" class="btn btn-secondary btn-sm">
                <i class="fas fa-arrow-left mr-1"></i> Kembali
            </a>
        </div>
        <div class="card card-primary card-outline">
            <div class="card-body box-profile">
                <div class="text-center">
                    <span class="img-circle elevation-2 d-inline-flex align-items-center justify-content-center bg-light" style="width:100px; height:100px; font-size: 2.5rem; color: #555;">
                        {{ $classroom->level }}
                    </span>
                </div>

                <h3 class="profile-username text-center">{{ $classroom->name }}</h3>
                <p class="text-muted text-center">{{ $classroom->major ?? 'Umum' }}</p>

                <ul class="list-group list-group-unbordered mb-3">
                    <li class="list-group-item">
                        <b>Jumlah Siswa</b> <a class="float-right">{{ $classroom->students->count() }}</a>
                    </li>
                    <li class="list-group-item">
                        <b>Tahun Ajaran</b> <a class="float-right text-success">Aktif</a>
                    </li>
                </ul>

                <a href="{{ route('admin.classrooms.edit', $classroom->id) }}" class="btn btn-warning btn-block"><b><i class="fas fa-edit"></i> Edit Kelas</b></a>
            </div>
        </div>

        <div class="card card-info">
            <div class="card-header">
                <h3 class="card-title">Struktur Organisasi</h3>
            </div>
            <div class="card-body">
                <strong><i class="fas fa-chalkboard-teacher mr-1"></i> Wali Kelas</strong>
                <p class="text-muted">
                    {{ $classroom->homeroomTeacher->name ?? '- Belum ditentukan -' }}
                </p>
                <hr>
                <strong><i class="fas fa-user-tie mr-1"></i> Ketua Kelas</strong>
                <p class="text-muted">
                    {{ $classroom->classPresident->name ?? '- Belum ditentukan -' }}
                </p>
            </div>
        </div>
    </div>
    <div class="col-md-9">
        <div class="card">
            <div class="card-header p-2">
                <ul class="nav nav-pills">
                    <li class="nav-item"><a class="nav-link active" href="#students" data-toggle="tab">Daftar Siswa</a></li>
                    <li class="nav-item"><a class="nav-link" href="#schedules" data-toggle="tab">Jadwal Pelajaran</a></li>
                    <li class="nav-item"><a class="nav-link" href="#pickets" data-toggle="tab">Jadwal Piket</a></li>
                </ul>
            </div><div class="card-body">
                <div class="tab-content">
                    
                    <div class="active tab-pane" id="students">
                        <table class="table table-striped table-hover">
                            <thead>
                                <tr>
                                    <th style="width: 10px">No</th>
                                    <th>NIS</th>
                                    <th>Nama Lengkap</th>
                                    <th>L/P</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($classroom->students as $student)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $student->nis }}</td>
                                    <td>
                                        {{ $student->name }}
                                        @if($classroom->president_id == $student->id)
                                            <span class="badge badge-warning ml-1">Ketua Kelas</span>
                                        @endif
                                    </td>
                                    <td>{{ $student->gender }}</td>
                                    <td>
                                        <span class="badge badge-success">Aktif</span>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="5" class="text-center text-muted">Belum ada siswa di kelas ini.</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="tab-pane" id="schedules">
                        <div class="row">
                            @foreach($days as $day)
                            <div class="col-md-6">
                                <div class="card card-outline card-primary">
                                    <div class="card-header">
                                        <h3 class="card-title">{{ $day }}</h3>
                                    </div>
                                    <div class="card-body p-0">
                                        <table class="table table-sm">
                                            <tbody>
                                                @if(isset($schedules[$day]))
                                                    @foreach($schedules[$day] as $schedule)
                                                    <tr>
                                                        <td width="30%" class="text-bold text-center bg-light">
                                                            {{ \Carbon\Carbon::parse($schedule->studyPeriod->start_time)->format('H:i') }} - 
                                                            {{ \Carbon\Carbon::parse($schedule->studyPeriod->end_time)->format('H:i') }}
                                                        </td>
                                                        <td>
                                                            <strong>{{ $schedule->subject->name }}</strong><br>
                                                            <small class="text-muted">{{ $schedule->teacher->name }}</small>
                                                        </td>
                                                    </tr>
                                                    @endforeach
                                                @else
                                                    <tr><td class="text-center text-muted">- Tidak ada jadwal -</td></tr>
                                                @endif
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>

                    <div class="tab-pane" id="pickets">
                        <div class="mb-3">
                            <button type="button" class="btn btn-primary btn-sm" data-toggle="modal" data-target="#modalPicket">
                                <i class="fas fa-plus"></i> Tambah Petugas Piket
                            </button>
                        </div>

                        <div class="row">
                            @foreach($days as $day)
                            <div class="col-md-4 mb-3">
                                <div class="card h-100 card-outline card-info">
                                    <div class="card-header">
                                        <h3 class="card-title font-weight-bold">{{ $day }}</h3>
                                    </div>
                                    <ul class="list-group list-group-flush">
                                        @if(isset($pickets[$day]))
                                            @foreach($pickets[$day] as $picket)
                                                <li class="list-group-item d-flex justify-content-between align-items-center p-2">
                                                    <span><i class="fas fa-user-graduate mr-2 text-muted"></i> {{ $picket->student->name }}</span>
                                                    
                                                    <form action="{{ route('admin.class-pickets.destroy', $picket->id) }}" method="POST" onsubmit="return confirm('Hapus {{ $picket->student->name }} dari piket {{ $day }}?')">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-xs btn-danger" title="Hapus">
                                                            <i class="fas fa-times"></i>
                                                        </button>
                                                    </form>
                                                </li>
                                            @endforeach
                                        @else
                                            <li class="list-group-item text-muted font-italic text-center small">Belum ada petugas</li>
                                        @endif
                                    </ul>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>
                    </div>
                </div></div>
        </div>
    </div>
    <div class="modal fade" id="modalPicket" tabindex="-1" role="dialog" aria-labelledby="modalPicketLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalPicketLabel">Tambah Petugas Piket</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form action="{{ route('admin.class-pickets.store') }}" method="POST">
                @csrf
                <input type="hidden" name="classroom_id" value="{{ $classroom->id }}">
                
                <div class="modal-body">
                    <div class="form-group">
                        <label>Hari</label>
                        <select name="day_of_week" class="form-control" required>
                            <option value="">-- Pilih Hari --</option>
                            @foreach($days as $day)
                                <option value="{{ $day }}">{{ $day }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Nama Siswa</label>
                        <select name="user_id" class="form-control select2" required style="width: 100%;">
                            <option value="">-- Pilih Siswa --</option>
                            @foreach($classroom->students as $student)
                                <option value="{{ $student->id }}">{{ $student->nis }} - {{ $student->name }}</option>
                            @endforeach
                        </select>
                        @if($classroom->students->isEmpty())
                            <small class="text-danger">Belum ada siswa di kelas ini. Tambahkan siswa terlebih dahulu.</small>
                        @endif
                    </div>
                </div>
                
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary" {{ $classroom->students->isEmpty() ? 'disabled' : '' }}>Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection