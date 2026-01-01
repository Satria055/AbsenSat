@extends('layouts.app')

@section('title', 'Laporan Jurnal Mengajar')

@section('content')
<div class="row">
    <div class="col-12">

        {{-- ========================================================= --}}
        {{-- BAGIAN FILTER JURNAL (UI/UX DIPERBAIKI) --}}
        {{-- ========================================================= --}}
        @php
            // Logika Buka Filter: Jika ada Kelas dipilih ATAU Tanggal BUKAN hari ini
            // Kita asumsikan default controller mengirim tanggal hari ini/bulan ini
            // Disini kita cek apakah request user berbeda dari default hari ini
            $isFiltered = (request('classroom_id') || 
                          (request('start_date', date('Y-m-d')) != date('Y-m-d')) || 
                          (request('end_date', date('Y-m-d')) != date('Y-m-d')));
        @endphp

        <div class="card card-outline card-primary {{ $isFiltered ? '' : 'collapsed-card' }} mb-4">
            <div class="card-header">
                <h3 class="card-title">
                    <i class="fas fa-filter mr-1"></i> Filter Jurnal
                    
                    {{-- Badge Tanggal --}}
                    <span class="badge badge-info ml-2" style="font-size: 0.8rem">
                        <i class="far fa-calendar-alt mr-1"></i> 
                        {{ \Carbon\Carbon::parse($startDate)->isoFormat('D MMM') }} - 
                        {{ \Carbon\Carbon::parse($endDate)->isoFormat('D MMM Y') }}
                    </span>

                    {{-- Badge Kelas (Jika ada) --}}
                    @if(request('classroom_id'))
                        @php $selectedClass = $classrooms->find(request('classroom_id')); @endphp
                        <span class="badge badge-warning ml-1" style="font-size: 0.8rem">
                            Kelas: {{ $selectedClass ? $selectedClass->level . ' ' . $selectedClass->name : 'Unknown' }}
                        </span>
                    @endif
                </h3>
                <div class="card-tools">
                    <button type="button" class="btn btn-tool" data-card-widget="collapse">
                        <i class="fas {{ $isFiltered ? 'fa-minus' : 'fa-plus' }}"></i>
                    </button>
                </div>
            </div>
            <div class="card-body">
                <form method="GET" action="{{ route('admin.journal-report.index') }}" id="filterForm">
                    <div class="row align-items-end">
                        
                        {{-- Filter Tanggal Awal --}}
                        <div class="col-md-3 mb-3">
                            <label for="filterStartDate" class="d-block text-muted font-weight-bold">Tanggal Awal:</label>
                            <div class="input-group shadow-sm">
                                <div class="input-group-prepend">
                                    <span class="input-group-text bg-white"><i class="far fa-calendar-alt text-primary"></i></span>
                                </div>
                                <input type="date" id="filterStartDate" name="start_date" class="form-control" 
                                       value="{{ $startDate }}" 
                                       onchange="this.form.submit()">
                            </div>
                        </div>

                        {{-- Filter Tanggal Akhir --}}
                        <div class="col-md-3 mb-3">
                            <label for="filterEndDate" class="d-block text-muted font-weight-bold">Tanggal Akhir:</label>
                            <div class="input-group shadow-sm">
                                <div class="input-group-prepend">
                                    <span class="input-group-text bg-white"><i class="far fa-calendar-alt text-primary"></i></span>
                                </div>
                                <input type="date" id="filterEndDate" name="end_date" class="form-control" 
                                       value="{{ $endDate }}" 
                                       onchange="this.form.submit()">
                            </div>
                        </div>

                        {{-- Tombol Aksi --}}
                        <div class="col-md-6 text-right mb-3">
                            @if($isFiltered)
                                <a href="{{ route('admin.journal-report.index') }}" class="btn btn-secondary btn-sm shadow-sm mr-1">
                                    <i class="fas fa-undo mr-1"></i> Reset
                                </a>
                            @endif
                            
                            {{-- Tombol Export PDF --}}
                            <a href="{{ route('admin.journal-report.pdf', request()->all()) }}" target="_blank" class="btn btn-danger btn-sm shadow-sm px-3 ml-1">
                                <i class="fas fa-file-pdf mr-1"></i> Export PDF
                            </a>
                        </div>

                        {{-- Filter Kelas (Radio Pills) --}}
                        <div class="col-12 mt-2">
                            <span class="d-block mb-2 text-muted font-weight-bold">Filter Kelas:</span>
                            
                            <div class="d-flex flex-wrap" style="max-height: 150px; overflow-y: auto;">
                                {{-- Opsi Semua --}}
                                <input type="radio" id="all_class" name="classroom_id" value="" 
                                       class="filter-radio" 
                                       onchange="this.form.submit()"
                                       {{ request('classroom_id') == '' ? 'checked' : '' }}>
                                <label for="all_class" class="filter-card shadow-sm mr-2 mb-2">
                                    Semua
                                </label>

                                {{-- Loop Kelas --}}
                                @foreach($classrooms as $c)
                                    <input type="radio" id="class_{{ $c->id }}" name="classroom_id" value="{{ $c->id }}" 
                                           class="filter-radio"
                                           onchange="this.form.submit()"
                                           {{ request('classroom_id') == $c->id ? 'checked' : '' }}>
                                    
                                    <label for="class_{{ $c->id }}" class="filter-card shadow-sm mr-2 mb-2">
                                        {{ $c->level }} {{ $c->name }}
                                    </label>
                                @endforeach
                            </div>
                        </div>

                    </div>
                </form>
            </div>
        </div>
        {{-- ========================================================= --}}

        <div class="card">
            <div class="card-header bg-white border-0 pt-4">
                <h3 class="card-title font-weight-bold">Monitoring Jurnal Guru</h3>
                <div class="card-tools">
                    <span class="badge badge-light border px-3 py-2">Total: {{ count($journals) }} Jurnal</span>
                </div>
            </div>
            
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover table-striped text-sm mb-0">
                        <thead class="bg-light">
                            <tr>
                                <th width="10" class="pl-3">No</th>
                                <th width="150">Waktu</th>
                                <th>Guru & Mapel</th>
                                <th>Materi & Modul</th>
                                <th class="text-center">Kehadiran Siswa</th>
                                <th width="80" class="text-center">Foto</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($journals as $journal)
                            <tr>
                                <td class="pl-3 align-middle">{{ $loop->iteration }}</td>
                                <td class="align-middle">
                                    <span class="d-block font-weight-bold text-dark">{{ \Carbon\Carbon::parse($journal->date)->isoFormat('D MMM Y') }}</span>
                                    <small class="text-muted">
                                        <i class="far fa-clock mr-1"></i> {{ \Carbon\Carbon::parse($journal->start_time)->format('H:i') }} WIB
                                    </small>
                                </td>
                                <td class="align-middle">
                                    <div class="user-block">
                                        <span class="username ml-0" style="font-size: 0.95rem;">{{ $journal->teacher->name }}</span>
                                        <span class="description ml-0">
                                            <span class="badge badge-light border mr-1">{{ $journal->classroom->level }} {{ $journal->classroom->name }}</span>
                                            {{ $journal->subject->name }}
                                        </span>
                                    </div>
                                </td>
                                <td class="align-middle">
                                    <p class="mb-1 text-wrap" style="font-size: 13px; max-width: 250px;">{{ Str::limit($journal->topic, 60) }}</p>
                                    @if($journal->teaching_module_path)
                                        <a href="{{ asset('storage/' . $journal->teaching_module_path) }}" target="_blank" class="btn btn-xs btn-outline-secondary mt-1">
                                            <i class="fas fa-download mr-1"></i> Modul Ajar
                                        </a>
                                    @endif
                                </td>
                                
                                <td class="text-center align-middle">
                                    <div class="mb-2">
                                        <span class="badge badge-success" title="Hadir">H: {{ $journal->countStatus('H') }}</span>
                                        <span class="badge badge-warning" title="Sakit">S: {{ $journal->countStatus('S') }}</span>
                                        <span class="badge badge-info" title="Izin">I: {{ $journal->countStatus('I') }}</span>
                                        <span class="badge badge-danger" title="Alpha">A: {{ $journal->countStatus('A') }}</span>
                                    </div>
                                    
                                    <button type="button" class="btn btn-xs btn-outline-primary shadow-sm" data-toggle="modal" data-target="#modal-detail-{{ $journal->id }}">
                                        <i class="fas fa-list-alt mr-1"></i> Rincian
                                    </button>

                                    <div class="modal fade" id="modal-detail-{{ $journal->id }}" tabindex="-1" aria-hidden="true">
                                        <div class="modal-dialog modal-lg text-left">
                                            <div class="modal-content">
                                                <div class="modal-header bg-light">
                                                    <h5 class="modal-title">Rincian Absensi Kelas</h5>
                                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                        <span aria-hidden="true">&times;</span>
                                                    </button>
                                                </div>
                                                <div class="modal-body p-0">
                                                    <table class="table table-striped mb-0">
                                                        <thead class="bg-light">
                                                            <tr>
                                                                <th class="pl-4">Nama Siswa</th>
                                                                <th class="text-center">Status</th>
                                                                <th>Bukti / Surat</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            @foreach($journal->attendances as $attendance)
                                                                @if($attendance->status != 'H') 
                                                                <tr>
                                                                    <td class="pl-4 align-middle">{{ $attendance->student->name }}</td>
                                                                    <td class="text-center align-middle">
                                                                        <span class="badge badge-{{ $attendance->status == 'S' ? 'warning' : ($attendance->status == 'I' ? 'info' : 'danger') }} px-2 py-1">
                                                                            {{ $attendance->status == 'S' ? 'SAKIT' : ($attendance->status == 'I' ? 'IZIN' : 'ALPHA') }}
                                                                        </span>
                                                                    </td>
                                                                    <td class="align-middle">
                                                                        @if($attendance->evidence_path)
                                                                            <a href="{{ asset('storage/' . $attendance->evidence_path) }}" target="_blank" class="btn btn-xs btn-primary shadow-sm">
                                                                                <i class="fas fa-file-image mr-1"></i> Lihat Surat
                                                                            </a>
                                                                        @else
                                                                            <span class="text-muted small font-italic">- Tidak ada file -</span>
                                                                        @endif
                                                                    </td>
                                                                </tr>
                                                                @endif
                                                            @endforeach
                                                            
                                                            @if($journal->attendances->where('status', '!=', 'H')->isEmpty())
                                                                <tr><td colspan="3" class="text-center text-success py-4"><i class="fas fa-check-circle mr-1"></i> Semua Siswa Hadir (Nihil Absen)</td></tr>
                                                            @endif
                                                        </tbody>
                                                    </table>
                                                </div>
                                                <div class="modal-footer bg-light">
                                                    <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal">Tutup</button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    </td>

                                <td class="text-center align-middle">
                                    @if($journal->photo_path)
                                        <a href="{{ asset('storage/' . $journal->photo_path) }}" target="_blank">
                                            <img src="{{ asset('storage/' . $journal->photo_path) }}" class="img-thumbnail shadow-sm" style="height: 40px; width: 40px; object-fit: cover;">
                                        </a>
                                    @else
                                        <span class="text-muted text-xs font-italic">-</span>
                                    @endif
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="6" class="text-center py-5 text-muted">
                                    <img src="https://cdni.iconscout.com/illustration/premium/thumb/empty-state-2130362-1800926.png" alt="Empty" style="width: 150px; opacity: 0.5;">
                                    <p class="mt-2">Belum ada data jurnal pada periode filter ini.</p>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

            </div>
        </div>
    </div>
</div>
@endsection