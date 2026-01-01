@extends('layouts.app')

@section('title', 'Rekap Aktivitas Mengajar')

@section('content')
<div class="row">
    <div class="col-12">

        {{-- ========================================================= --}}
        {{-- BAGIAN FILTER (UI/UX DIPERBAIKI) --}}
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
                <form method="GET" action="{{ route('admin.teaching-recap.index') }}">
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
                                <a href="{{ route('admin.teaching-recap.index') }}" class="btn btn-secondary btn-sm shadow-sm mr-1">
                                    <i class="fas fa-undo mr-1"></i> Reset ke Bulan Ini
                                </a>
                            @endif
                            <button type="button" class="btn btn-success btn-sm shadow-sm px-3" onclick="window.print()">
                                <i class="fas fa-print mr-1"></i> Cetak Web
                            </button>
                            
                            {{-- Tombol Export PDF --}}
                            <a href="{{ route('admin.teaching-recap.pdf', request()->all()) }}" target="_blank" class="btn btn-danger btn-sm shadow-sm px-3 ml-1">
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
                <h3 class="card-title font-weight-bold">
                    <i class="fas fa-chalkboard-teacher mr-1"></i> Matriks Rekapitulasi Jurnal
                </h3>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-bordered table-sm text-center table-hover" style="font-size: 12px;">
                        <thead class="bg-light">
                            <tr>
                                {{-- Beri min-width agar nama guru tidak terpotong --}}
                                <th rowspan="2" class="align-middle pl-3 text-left" style="min-width: 250px;">Nama Guru</th>
                                
                                <th colspan="{{ $daysInMonth }}">Tanggal (Jumlah Sesi)</th>
                                
                                {{-- PERBAIKAN: Tambahkan style width: 80px agar lebih lega --}}
                                <th rowspan="2" class="align-middle bg-info text-white" style="width: 80px;">Total</th>
                            </tr>
                            <tr>
                                @foreach($dates as $d)
                                    {{-- Lebar kolom tanggal dijaga tetap kecil --}}
                                    <th style="width: 28px; padding: 2px;">{{ $d }}</th>
                                @endforeach
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($teachers as $guru)
                                @php $totalSesi = 0; @endphp
                                <tr>
                                    <td class="text-left px-3 font-weight-bold align-middle">{{ $guru->name }}</td>
                                    
                                    @foreach($dates as $d)
                                        @php
                                            $count = $recap[$guru->id][$d] ?? 0;
                                            $totalSesi += $count;
                                        @endphp
                                        <td class="align-middle">
                                            @if($count > 0)
                                                <span class="badge badge-success" style="width: 20px;">{{ $count }}</span>
                                            @else
                                                <span class="text-muted text-xs font-italic">-</span>
                                            @endif
                                        </td>
                                    @endforeach

                                    <td class="font-weight-bold align-middle bg-light">{{ $totalSesi }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="p-3 border-top">
                    <small class="text-muted">
                        <i class="fas fa-info-circle mr-1"></i> Angka dalam tabel menunjukkan jumlah sesi/jam mengajar yang tercatat dalam jurnal harian guru.
                    </small>
                </div>
            </div>
        </div>

    </div>
</div>
@endsection