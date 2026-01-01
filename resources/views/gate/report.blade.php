@extends('layouts.app')

@section('title', 'Laporan Rekap Absensi')

@section('content')
<div class="row">
    <div class="col-12">

        {{-- ========================================================= --}}
        {{-- BAGIAN FILTER LAPORAN (UI/UX DIPERBAIKI) --}}
        {{-- ========================================================= --}}
        @php
            // Logika Buka Filter: Jika Kelas dipilih ATAU (Bulan/Tahun bukan saat ini)
            $isFiltered = (request('classroom_id') || 
                          (request('month', date('m')) != date('m')) || 
                          (request('year', date('Y')) != date('Y')));
        @endphp

        <div class="card card-outline card-primary {{ $isFiltered ? '' : 'collapsed-card' }} mb-4">
            <div class="card-header">
                <h3 class="card-title">
                    <i class="fas fa-filter mr-1"></i> Filter Laporan
                    
                    {{-- Badge Periode --}}
                    <span class="badge badge-info ml-2" style="font-size: 0.8rem">
                        <i class="far fa-calendar-alt mr-1"></i> 
                        {{ \Carbon\Carbon::create()->month($month)->isoFormat('MMMM') }} {{ $year }}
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
                <form method="GET" action="{{ route('admin.gate.report') }}" id="filterForm">
                    <div class="row align-items-end">
                        
                        {{-- Filter Waktu --}}
                        <div class="col-md-3 mb-3">
                            <label for="filterMonth" class="d-block text-muted font-weight-bold">Bulan:</label>
                            <select id="filterMonth" name="month" class="form-control" onchange="this.form.submit()">
                                @for($m=1; $m<=12; $m++)
                                    <option value="{{ $m }}" {{ $month == $m ? 'selected' : '' }}>
                                        {{ \Carbon\Carbon::create()->month($m)->isoFormat('MMMM') }}
                                    </option>
                                @endfor
                            </select>
                        </div>

                        <div class="col-md-2 mb-3">
                            <label for="filterYear" class="d-block text-muted font-weight-bold">Tahun:</label>
                            <select id="filterYear" name="year" class="form-control" onchange="this.form.submit()">
                                @for($y=date('Y'); $y>=2020; $y--)
                                    <option value="{{ $y }}" {{ $year == $y ? 'selected' : '' }}>{{ $y }}</option>
                                @endfor
                            </select>
                        </div>

                        {{-- Tombol Aksi --}}
                        <div class="col-md-7 text-right mb-3">
                            @if($isFiltered)
                                <a href="{{ route('admin.gate.report') }}" class="btn btn-secondary btn-sm shadow-sm mr-1">
                                    <i class="fas fa-undo mr-1"></i> Reset
                                </a>
                            @endif
                            <button type="button" class="btn btn-success btn-sm shadow-sm px-3" onclick="window.print()">
                                <i class="fas fa-print mr-1"></i> Cetak
                            </button>
                            <a href="{{ route('admin.gate.report.pdf', request()->all()) }}" target="_blank" class="btn btn-danger btn-sm shadow-sm px-3 ml-1">
                                <i class="fas fa-file-pdf mr-1"></i> Export PDF
                            </a>
                        </div>

                        {{-- Filter Kelas (Radio Pills) --}}
                        <div class="col-12 mt-2">
                            <span class="d-block mb-2 text-muted font-weight-bold">Filter Kelas:</span>
                            
                            <div class="d-flex flex-wrap" style="max-height: 150px; overflow-y: auto;">
                                <input type="radio" id="all_class" name="classroom_id" value="" 
                                       class="filter-radio" 
                                       onchange="this.form.submit()"
                                       {{ request('classroom_id') == '' ? 'checked' : '' }}>
                                <label for="all_class" class="filter-card shadow-sm mr-2 mb-2">
                                    Semua
                                </label>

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
            <div class="card-header bg-primary">
                <h3 class="card-title">Matriks Kehadiran</h3>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered table-sm text-center table-hover" style="font-size: 12px;">
                        <thead class="bg-light">
                            <tr>
                                <th rowspan="2" class="align-middle" style="min-width: 200px;">Nama Siswa</th>
                                <th colspan="{{ $daysInMonth }}">Tanggal</th>
                                <th colspan="5">Total</th>
                            </tr>
                            <tr>
                                @foreach($dates as $d)
                                    <th style="width: 25px;">{{ $d }}</th>
                                @endforeach
                                <th class="bg-success text-white" title="Hadir">H</th>
                                <th class="bg-warning text-dark" title="Terlambat">T</th>
                                <th class="bg-info text-white" title="Sakit">S</th>
                                <th class="bg-primary text-white" title="Izin">I</th>
                                <th class="bg-danger text-white" title="Alpha">A</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($students as $student)
                                @php
                                    $totalH = 0; $totalT = 0; $totalS = 0; $totalI = 0; $totalA = 0;
                                @endphp
                                <tr>
                                    <td class="text-left font-weight-bold px-2">{{ $student->name }}</td>
                                    
                                    @foreach($dates as $d)
                                        @php
                                            $statusCode = '-';
                                            $cellClass = '';
                                            
                                            if(isset($attendances[$student->id][$d])) {
                                                $log = $attendances[$student->id][$d]->first();
                                                $dbStatus = $log->status;
                                                
                                                if ($dbStatus == 'Hadir') { 
                                                    $statusCode = 'H'; $totalH++; $cellClass = 'text-success font-weight-bold bg-light-success';
                                                } elseif ($dbStatus == 'Terlambat') { 
                                                    $statusCode = 'T'; $totalT++; $cellClass = 'text-warning font-weight-bold bg-light-warning';
                                                } elseif ($dbStatus == 'Sakit') { 
                                                    $statusCode = 'S'; $totalS++; $cellClass = 'text-info font-weight-bold bg-light-info';
                                                } elseif ($dbStatus == 'Izin') { 
                                                    $statusCode = 'I'; $totalI++; $cellClass = 'text-primary font-weight-bold bg-light-primary';
                                                } elseif ($dbStatus == 'Alpha') { 
                                                    $statusCode = 'A'; $totalA++; $cellClass = 'text-danger font-weight-bold bg-light-danger';
                                                }
                                            }
                                        @endphp

                                        <td class="{{ $cellClass }}">{{ $statusCode }}</td>
                                    @endforeach

                                    <td class="font-weight-bold">{{ $totalH }}</td>
                                    <td class="font-weight-bold">{{ $totalT }}</td>
                                    <td class="font-weight-bold">{{ $totalS }}</td>
                                    <td class="font-weight-bold">{{ $totalI }}</td>
                                    <td class="font-weight-bold">{{ $totalA }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="{{ $daysInMonth + 6 }}">Data siswa tidak ditemukan.</td>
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

@push('styles')
<style>
    /* Highlight Cell Background */
    .bg-light-success { background-color: #e8f5e9 !important; }
    .bg-light-warning { background-color: #fff3e0 !important; }
    .bg-light-info    { background-color: #e1f5fe !important; }
    .bg-light-primary { background-color: #e3f2fd !important; }
    .bg-light-danger  { background-color: #ffebee !important; }
</style>
@endpush