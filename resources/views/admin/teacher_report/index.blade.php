@extends('layouts.app')

@section('title', 'Rekap Absensi Guru')

@section('content')
<div class="row">
    <div class="col-12">

        {{-- ========================================================= --}}
        {{-- BAGIAN FILTER LAPORAN (UI/UX DIPERBAIKI) --}}
        {{-- ========================================================= --}}
        @php
            // Logika Buka Filter: Jika Bulan/Tahun BUKAN saat ini (Historis)
            $isFiltered = (request('month', date('m')) != date('m')) || 
                          (request('year', date('Y')) != date('Y'));
        @endphp

        <div class="card card-outline card-primary {{ $isFiltered ? '' : 'collapsed-card' }} mb-4">
            <div class="card-header">
                <h3 class="card-title">
                    <i class="fas fa-filter mr-1"></i> Filter Periode
                    
                    {{-- Badge Periode --}}
                    <span class="badge badge-info ml-2" style="font-size: 0.8rem">
                        <i class="far fa-calendar-alt mr-1"></i> 
                        {{ \Carbon\Carbon::create()->month($month)->isoFormat('MMMM') }} {{ $year }}
                    </span>
                </h3>
                <div class="card-tools">
                    <button type="button" class="btn btn-tool" data-card-widget="collapse">
                        <i class="fas {{ $isFiltered ? 'fa-minus' : 'fa-plus' }}"></i>
                    </button>
                </div>
            </div>
            <div class="card-body">
                <form method="GET" action="{{ route('admin.teacher-report.index') }}">
                    <div class="row align-items-end">
                        
                        {{-- Filter Bulan --}}
                        <div class="col-md-3 mb-3">
                            <label for="filterMonth" class="d-block text-muted">Bulan:</label>
                            <select id="filterMonth" name="month" class="form-control" onchange="this.form.submit()">
                                @for($m=1; $m<=12; $m++)
                                    <option value="{{ $m }}" {{ $month == $m ? 'selected' : '' }}>
                                        {{ \Carbon\Carbon::create()->month($m)->isoFormat('MMMM') }}
                                    </option>
                                @endfor
                            </select>
                        </div>

                        {{-- Filter Tahun --}}
                        <div class="col-md-2 mb-3">
                            <label for="filterYear" class="d-block text-muted">Tahun:</label>
                            <select id="filterYear" name="year" class="form-control" onchange="this.form.submit()">
                                @for($y=date('Y'); $y>=2020; $y--)
                                    <option value="{{ $y }}" {{ $year == $y ? 'selected' : '' }}>{{ $y }}</option>
                                @endfor
                            </select>
                        </div>

                        {{-- Tombol Aksi --}}
                        <div class="col-md-7 text-right mb-3">
                            @if($isFiltered)
                                <a href="{{ route('admin.teacher-report.index') }}" class="btn btn-secondary btn-sm shadow-sm mr-1">
                                    <i class="fas fa-undo mr-1"></i> Reset ke Bulan Ini
                                </a>
                            @endif
                            <button type="button" class="btn btn-success btn-sm shadow-sm px-3" onclick="window.print()">
                                <i class="fas fa-print mr-1"></i> Cetak Web
                            </button>
                            {{-- Tombol Export PDF --}}
                            <a href="{{ route('admin.teacher-report.pdf', request()->all()) }}" target="_blank" class="btn btn-danger btn-sm shadow-sm px-3 ml-1">
                                <i class="fas fa-file-pdf mr-1"></i> Export PDF
                            </a>
                        </div>

                    </div>
                </form>
            </div>
        </div>
        {{-- ========================================================= --}}

        <div class="card">
            <div class="card-header bg-white border-0 pt-4">
                <h3 class="card-title font-weight-bold">Matriks Kehadiran Guru</h3>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-bordered table-sm text-center table-hover" style="font-size: 12px;">
                        <thead class="bg-light">
                            <tr>
                                {{-- Beri min-width pada Nama agar tidak terlalu sempit --}}
                                <th rowspan="2" class="align-middle pl-3 text-left" style="min-width: 250px;">Nama Guru</th>
                                <th colspan="{{ $daysInMonth }}">Tanggal</th>
                                {{-- Set lebar total section agar tidak melar --}}
                                <th colspan="6" style="width: 240px;">Total</th> 
                            </tr>
                            <tr>
                                @foreach($dates as $d) 
                                    {{-- Perkecil lebar kolom tanggal --}}
                                    <th style="width: 28px; padding: 2px;">{{ $d }}</th> 
                                @endforeach
                                
                                {{-- KUNCI PERBAIKAN: Tambahkan style="width: 40px;" pada setiap TH Total --}}
                                <th class="bg-success text-white" style="width: 40px;" title="Hadir">H</th>
                                <th class="bg-warning text-dark"  style="width: 40px;" title="Terlambat">T</th>
                                <th class="bg-info text-white"    style="width: 40px;" title="Sakit">S</th>
                                <th class="bg-primary text-white" style="width: 40px;" title="Izin">I</th>
                                <th class="bg-secondary text-white" style="width: 40px;" title="Dinas Luar">D</th> 
                                
                                {{-- Kolom Alpha juga diset fix 40px --}}
                                <th class="bg-danger text-white"  style="width: 40px;" title="Alpha">A</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($teachers as $guru)
                                @php 
                                    // Reset Counter
                                    $tH=0; $tT=0; $tS=0; $tI=0; $tD=0; $tA=0; 
                                @endphp
                                <tr>
                                    <td class="text-left px-3 font-weight-bold align-middle">{{ $guru->name }}</td>
                                    
                                    @foreach($dates as $d)
                                        @php
                                            $code = '-';
                                            $class = 'text-muted font-italic'; // Default style untuk kosong

                                            if(isset($attendances[$guru->id][$d])) {
                                                $log = $attendances[$guru->id][$d]->first();
                                                
                                                // LOGIKA STATUS REAL-TIME
                                                if ($log->status == 'Hadir') { 
                                                    $code = 'H'; $class = 'text-success font-weight-bold bg-light-success'; $tH++; 
                                                } elseif ($log->status == 'Terlambat') { 
                                                    $code = 'T'; $class = 'text-warning font-weight-bold bg-light-warning'; $tT++; 
                                                } elseif ($log->status == 'Sakit') { 
                                                    $code = 'S'; $class = 'text-info font-weight-bold bg-light-info'; $tS++; 
                                                } elseif ($log->status == 'Izin') { 
                                                    $code = 'I'; $class = 'text-primary font-weight-bold bg-light-primary'; $tI++; 
                                                } elseif ($log->status == 'Dinas Luar') { 
                                                    $code = 'D'; $class = 'text-secondary font-weight-bold bg-light-secondary'; $tD++; 
                                                } elseif ($log->status == 'Alpha') { 
                                                    $code = 'A'; $class = 'text-danger font-weight-bold bg-light-danger'; $tA++; 
                                                }
                                            }
                                        @endphp
                                        <td class="{{ $class }} align-middle">{{ $code }}</td>
                                    @endforeach

                                    <td class="font-weight-bold align-middle bg-light">{{ $tH }}</td>
                                    <td class="font-weight-bold align-middle bg-light">{{ $tT }}</td>
                                    <td class="font-weight-bold align-middle bg-light">{{ $tS }}</td>
                                    <td class="font-weight-bold align-middle bg-light">{{ $tI }}</td>
                                    <td class="font-weight-bold align-middle bg-light">{{ $tD }}</td>
                                    <td class="font-weight-bold align-middle bg-light">{{ $tA }}</td>
                                </tr>
                            @endforeach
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
    /* Highlight Cell Background agar mudah dibaca */
    .bg-light-success { background-color: #e8f5e9 !important; }
    .bg-light-warning { background-color: #fff3e0 !important; }
    .bg-light-info    { background-color: #e1f5fe !important; }
    .bg-light-primary { background-color: #e3f2fd !important; }
    .bg-light-secondary { background-color: #f8f9fa !important; } /* Dinas */
    .bg-light-danger  { background-color: #ffebee !important; }
</style>
@endpush