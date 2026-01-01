@extends('layouts.app')

@section('title', 'Monitoring Absensi Guru')

@section('content')
<div class="row">
    <div class="col-12">

        {{-- ========================================================= --}}
        {{-- BAGIAN FILTER (UI/UX DIPERBAIKI) --}}
        {{-- ========================================================= --}}
        @php
            // Logika Buka Filter: Jika Tanggal BUKAN hari ini (Admin melihat histori)
            $isFiltered = (request('date', date('Y-m-d')) != date('Y-m-d'));
        @endphp

        <div class="card card-outline card-primary {{ $isFiltered ? '' : 'collapsed-card' }} mb-4">
            <div class="card-header">
                <h3 class="card-title">
                    <i class="fas fa-filter mr-1"></i> Filter Tanggal
                    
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
                <form method="GET" action="{{ route('admin.teacher-attendance.index') }}">
                    <div class="row align-items-center">
                        
                        <div class="col-md-6">
                            <label for="filterDateGuru" class="d-block text-muted">Pilih Tanggal Log:</label>
                            <div class="input-group shadow-sm">
                                <div class="input-group-prepend">
                                    <span class="input-group-text bg-white"><i class="far fa-calendar-alt text-primary"></i></span>
                                </div>
                                <input type="date" id="filterDateGuru" name="date" class="form-control" 
                                       value="{{ $date }}" 
                                       onchange="this.form.submit()">
                            </div>
                        </div>

                        <div class="col-md-6 text-right mt-3 mt-md-0">
                            {{-- Tombol Reset (Hanya muncul jika filter aktif) --}}
                            @if($isFiltered)
                                <a href="{{ route('admin.teacher-attendance.index') }}" class="btn btn-secondary shadow-sm mr-1">
                                    <i class="fas fa-undo mr-1"></i> Reset
                                </a>
                            @endif

                            {{-- TOMBOL EXPORT PDF (BARU) --}}
                            <a href="{{ route('admin.teacher-attendance.pdf', request()->all()) }}" target="_blank" class="btn btn-danger shadow-sm">
                                <i class="fas fa-file-pdf mr-1"></i> Export PDF
                            </a>
                        </div>

                    </div>
                </form>
            </div>
        </div>
        {{-- ========================================================= --}}

        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Log Kehadiran Guru</h3>
                <div class="card-tools">
                    <span class="badge badge-light border px-2 py-1">{{ count($attendances) }} Data</span>
                </div>
            </div>
            <div class="card-body table-responsive p-0">
                <table class="table table-hover text-nowrap table-striped">
                    <thead>
                        <tr>
                            <th width="5%">No</th>
                            <th>Waktu</th>
                            <th>Nama Guru</th>
                            <th>Foto Selfie</th>
                            <th>Lokasi</th>
                            <th>Status</th>
                            <th>Jarak</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($attendances as $row)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            
                            {{-- 1. KOLOM WAKTU --}}
                            <td>
                                @if($row->status == 'Hadir' || $row->status == 'Terlambat')
                                    {{-- Jika Masuk Fisik: Tampilkan Jam --}}
                                    <span class="d-block font-weight-bold text-success">{{ $row->check_in_time }}</span>
                                    <small class="text-muted">Pulang: {{ $row->check_out_time ?? '-' }}</small>
                                @else
                                    {{-- Jika Izin/Sakit: Tampilkan Label E-Izin --}}
                                    <span class="badge badge-light border text-muted">
                                        <i class="fas fa-envelope-open-text mr-1"></i> Via E-Izin
                                    </span>
                                @endif
                            </td>

                            {{-- 2. KOLOM GURU --}}
                            <td>
                                <div class="d-flex align-items-center">
                                    @if($row->user->avatar)
                                        <img src="{{ asset('storage/' . $row->user->avatar) }}" class="img-circle mr-2 elevation-1" style="width: 30px; height: 30px; object-fit: cover;">
                                    @else
                                        <img src="https://ui-avatars.com/api/?name={{ urlencode($row->user->name) }}" class="img-circle mr-2 elevation-1" style="width: 30px; height: 30px;">
                                    @endif
                                    <div>
                                        <span class="d-block font-weight-bold">{{ $row->user->name }}</span>
                                        <small class="text-muted">{{ $row->user->nip ?? 'Non-NIP' }}</small>
                                    </div>
                                </div>
                            </td>

                            {{-- 3. KOLOM FOTO / BUKTI --}}
                            <td>
                                @if($row->photo_path)
                                    <a href="{{ asset('storage/' . $row->photo_path) }}" target="_blank">
                                        @if($row->status == 'Hadir' || $row->status == 'Terlambat')
                                            {{-- Jika Hadir: Tampilkan Thumbnail Selfie --}}
                                            <img src="{{ asset('storage/' . $row->photo_path) }}" class="img-thumbnail shadow-sm" style="height: 40px; width: 40px; object-fit: cover;" title="Lihat Selfie">
                                        @else
                                            {{-- Jika Izin: Tampilkan Ikon Dokumen --}}
                                            <div class="btn btn-xs btn-outline-info" title="Lihat Bukti Surat">
                                                <i class="fas fa-file-alt"></i> Bukti
                                            </div>
                                        @endif
                                    </a>
                                @else
                                    <span class="text-muted text-xs">-</span>
                                @endif
                            </td>

                            {{-- 4. KOLOM LOKASI --}}
                            <td>
                                @if($row->coordinates)
                                    <a href="https://www.google.com/maps/search/?api=1&query={{ $row->coordinates }}" target="_blank" class="btn btn-xs btn-outline-primary">
                                        <i class="fas fa-map-marker-alt mr-1"></i> Cek Peta
                                    </a>
                                @else
                                    <span class="text-muted text-xs">-</span>
                                @endif
                            </td>

                            {{-- 5. KOLOM STATUS --}}
                            <td>
                                @if($row->status == 'Hadir')
                                    <span class="badge badge-success">HADIR</span>
                                @elseif($row->status == 'Terlambat')
                                    <span class="badge badge-danger">TERLAMBAT</span>
                                @elseif($row->status == 'Sakit')
                                    <span class="badge badge-info">SAKIT</span>
                                @elseif($row->status == 'Izin')
                                    <span class="badge badge-warning text-white">IZIN</span>
                                @elseif($row->status == 'Dinas Luar')
                                    <span class="badge badge-primary">DINAS</span>
                                @else
                                    <span class="badge badge-secondary">{{ $row->status }}</span>
                                @endif
                            </td>

                            {{-- 6. KOLOM JARAK --}}
                            <td>
                                @if($row->status == 'Hadir' || $row->status == 'Terlambat')
                                    <span class="badge badge-light border">{{ round($row->distance_meter) }} m</span>
                                @else
                                    <span class="text-muted text-xs">-</span>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted py-5">
                                <img src="https://cdni.iconscout.com/illustration/premium/thumb/empty-state-2130362-1800926.png" alt="Empty" style="width: 150px; opacity: 0.5;">
                                <p class="mt-2">Belum ada log kehadiran pada tanggal ini.</p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection