@extends('layouts.app')

@section('title', 'Monitoring Absensi')

@section('content')
<div class="row">
    <div class="col-12">
        
        <div class="card">
            <div class="card-header bg-primary">
                <h3 class="card-title">Log Absensi Harian</h3>
                <div class="card-tools">
                    <span class="badge badge-light">{{ $attendances->count() }} Data</span>
                </div>
            </div>
            
            <div class="card-body">
                
                @php
                    $isFiltered = (request('classroom_id') || (request('date', date('Y-m-d')) != date('Y-m-d')));
                @endphp

                <div class="card card-outline card-primary {{ $isFiltered ? '' : 'collapsed-card' }} mb-4">
                    <div class="card-header">
                        <h3 class="card-title">
                            <i class="fas fa-filter mr-1"></i> Filter Data
                            <span class="badge badge-info ml-2" style="font-size: 0.8rem">
                                <i class="far fa-calendar-alt mr-1"></i> {{ \Carbon\Carbon::parse($date)->isoFormat('D MMMM Y') }}
                            </span>
                        </h3>
                        <div class="card-tools">
                            <button type="button" class="btn btn-tool" data-card-widget="collapse">
                                <i class="fas {{ $isFiltered ? 'fa-minus' : 'fa-plus' }}"></i>
                            </button>
                        </div>
                    </div>
                    <div class="card-body">
                        <form method="GET" action="{{ route('admin.gate.index') }}" id="filterForm">
                            <div class="row">
                                
                                {{-- [PERBAIKAN 1] Tambahkan ID pada Input & FOR pada Label --}}
                                <div class="col-md-4 mb-3">
                                    {{-- Tambahkan for="filterDate" --}}
                                    <label for="filterDate" class="d-block text-muted font-weight-bold">Tanggal Absensi:</label>
                                    <div class="input-group shadow-sm">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text bg-white"><i class="far fa-calendar-alt text-primary"></i></span>
                                        </div>
                                        {{-- Tambahkan id="filterDate" --}}
                                        <input type="date" id="filterDate" name="date" class="form-control" 
                                            value="{{ $date }}" 
                                            onchange="this.form.submit()">
                                    </div>
                                </div>

                                {{-- [PERBAIKAN 2] Ganti <label> jadi <span> agar tidak dianggap error aksesibilitas --}}
                                <div class="col-md-8 mb-3">
                                    <span class="d-block text-muted font-weight-bold mb-2">Filter Kelas:</span>
                                    
                                    {{-- 1. TAMPILAN ADMIN: Radio Button Pilih Kelas --}}
                                    @role('admin')
                                    <div class="d-flex flex-wrap" style="max-height: 150px; overflow-y: auto;">
                                        <input type="radio" id="all_class" name="classroom_id" value="" 
                                            class="filter-radio" 
                                            onchange="this.form.submit()"
                                            {{ request('classroom_id') == '' ? 'checked' : '' }}>
                                        
                                        {{-- Label ini SUDAH BENAR karena ada for="all_class" --}}
                                        <label for="all_class" class="filter-card shadow-sm mr-2 mb-2">
                                            Semua
                                        </label>

                                        @foreach($classrooms as $c)
                                            <input type="radio" id="class_{{ $c->id }}" name="classroom_id" value="{{ $c->id }}" 
                                                class="filter-radio"
                                                onchange="this.form.submit()"
                                                {{ request('classroom_id') == $c->id ? 'checked' : '' }}>
                                            
                                            {{-- Label ini SUDAH BENAR --}}
                                            <label for="class_{{ $c->id }}" class="filter-card shadow-sm mr-2 mb-2">
                                                {{ $c->level }} {{ $c->name }}
                                            </label>
                                        @endforeach
                                    </div>
                                    @endrole

                                    {{-- 2. TAMPILAN GURU: Info Statis Saja --}}
                                    @role('guru')
                                        @php
                                            $activeClass = $classrooms->firstWhere('id', request('classroom_id'));
                                        @endphp
                                        <div class="alert alert-light border border-info shadow-sm">
                                            <i class="fas fa-info-circle text-info mr-2"></i>
                                            Anda sedang memantau log absensi kelas: 
                                            <span class="font-weight-bold badge badge-warning ml-1" style="font-size: 100%;">
                                                {{ $activeClass ? $activeClass->level.' '.$activeClass->name : 'Kelas Perwalian' }}
                                            </span>
                                            <input type="hidden" name="classroom_id" value="{{ request('classroom_id') }}">
                                        </div>
                                    @endrole
                                </div>

                                <div class="col-12 text-right">
                                    {{-- Reset hanya untuk Admin --}}
                                    @role('admin')
                                        @if($isFiltered)
                                            <a href="{{ route('admin.gate.index') }}" class="btn btn-secondary btn-sm shadow-sm px-3">
                                                <i class="fas fa-undo mr-1"></i> Reset Filter
                                            </a>
                                        @endif
                                    @endrole

                                    <a href="{{ route('admin.gate.monitoring.pdf', request()->all()) }}" target="_blank" class="btn btn-danger btn-sm shadow-sm px-3 ml-1" title="Export Laporan Harian">
                                        <i class="fas fa-file-pdf"></i> Export PDF
                                    </a>
                                </div>

                            </div>
                        </form>
                    </div>
                </div>

                <div class="table-responsive">
                    {{-- Summary Box --}}
                    <div class="row mb-3">
                        <div class="col-md-3"><div class="alert alert-success m-0 py-2 text-center"><strong>{{ $summary['hadir'] }}</strong> Hadir</div></div>
                        <div class="col-md-3"><div class="alert alert-warning m-0 py-2 text-center text-dark"><strong>{{ $summary['telat'] }}</strong> Telat</div></div>
                        <div class="col-md-3"><div class="alert alert-info m-0 py-2 text-center"><strong>{{ $summary['izin'] }}</strong> Izin/Sakit</div></div>
                        <div class="col-md-3"><div class="alert alert-danger m-0 py-2 text-center"><strong>{{ $summary['alpha'] }}</strong> Alpha</div></div>
                    </div>
                    
                    {{-- Tabel Data --}}
                    <table class="table table-hover text-nowrap table-striped">
                        <thead>
                            <tr>
                                <th width="5%">No</th>
                                <th>Waktu Masuk</th>
                                <th>Waktu Pulang</th>
                                <th>Nama Siswa</th>
                                <th>Kelas</th>
                                <th>Status</th>
                                <th>Keterangan</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($attendances as $row)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>
                                    @if($row->check_in_time)
                                        <span class="font-weight-bold text-success">{{ \Carbon\Carbon::parse($row->check_in_time)->format('H:i') }}</span>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                                <td>
                                    @if($row->check_out_time)
                                        <span class="font-weight-bold text-primary">{{ \Carbon\Carbon::parse($row->check_out_time)->format('H:i') }}</span>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        @if($row->user->avatar)
                                            <img src="{{ asset('storage/' . $row->user->avatar) }}" class="img-circle mr-2 elevation-1" style="width: 30px; height: 30px; object-fit: cover;">
                                        @else
                                            <img src="https://ui-avatars.com/api/?name={{ urlencode($row->user->name) }}" class="img-circle mr-2 elevation-1" style="width: 30px; height: 30px;">
                                        @endif
                                        <div>
                                            <span class="d-block font-weight-bold">{{ $row->user->name }}</span>
                                            <small class="text-muted">{{ $row->user->nis }}</small>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <span class="badge badge-info">{{ $row->user->classroom->level ?? '' }} {{ $row->user->classroom->name ?? '-' }}</span>
                                </td>
                                <td>
                                    @if($row->status == 'Hadir')
                                        <span class="badge badge-success">HADIR</span>
                                    @elseif($row->status == 'Terlambat')
                                        <span class="badge badge-danger">TERLAMBAT</span>
                                    @elseif($row->status == 'Sakit')
                                        <span class="badge badge-warning text-white">SAKIT</span>
                                    @elseif($row->status == 'Izin')
                                        <span class="badge badge-info">IZIN</span>
                                    @else
                                        <span class="badge badge-secondary">{{ $row->status }}</span>
                                    @endif
                                </td>
                                <td>
                                    <small class="text-muted"><i class="fas fa-map-marker-alt mr-1"></i> {{ $row->device_info ?? 'Scanner' }}</small>
                                </td>
                                <td>
                                    <form action="{{ route('admin.gate.destroy', $row->id) }}" method="POST" class="delete-form d-inline">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm shadow-sm" title="Hapus">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="8" class="text-center py-5 text-muted">
                                    <img src="https://cdni.iconscout.com/illustration/premium/thumb/empty-state-2130362-1800926.png" alt="Empty" style="width: 150px; opacity: 0.5;">
                                    <p class="mt-2">Belum ada data absensi untuk tanggal ini.</p>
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