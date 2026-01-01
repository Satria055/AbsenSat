@extends('layouts.app')

@section('title', 'Jadwal Mengajar')

@section('content')
<div class="row">
    
    {{-- Header Tanggal Modern --}}
    <div class="col-12 mb-4">
        <div class="d-flex align-items-center justify-content-between bg-white p-3 rounded shadow-sm border-left border-primary" style="border-left-width: 5px !important;">
            <div>
                <h5 class="font-weight-bold mb-0 text-dark">{{ $todayName }}</h5>
                <small class="text-muted">{{ \Carbon\Carbon::parse($todayDate)->isoFormat('D MMMM Y') }}</small>
            </div>
            <div class="text-right">
                <span class="badge badge-light border px-3 py-2">
                    <i class="fas fa-clock mr-1 text-primary"></i> Hari Ini
                </span>
            </div>
        </div>
    </div>

    {{-- LOOP JADWAL --}}
    @forelse($schedules as $sched)
        <div class="col-lg-4 col-md-6 col-12">
            {{-- Card Logic: Warna Hijau jika sudah diisi, Biru jika belum --}}
            <div class="card card-outline {{ $sched->today_journal ? 'card-success' : 'card-primary' }} shadow-sm h-100">
                <div class="card-header border-0 bg-white pb-0">
                    <div class="d-flex justify-content-between">
                        <span class="badge {{ $sched->today_journal ? 'badge-success' : 'badge-primary' }} px-2">
                            {{ $sched->today_journal ? 'SELESAI' : 'BELUM DIISI' }}
                        </span>
                        <small class="font-weight-bold text-muted">
                            <i class="far fa-clock mr-1"></i>
                            {{ \Carbon\Carbon::parse($sched->studyPeriod->start_time)->format('H:i') }} - 
                            {{ \Carbon\Carbon::parse($sched->studyPeriod->end_time)->format('H:i') }}
                        </small>
                    </div>
                </div>
                
                <div class="card-body pt-2">
                    <h5 class="font-weight-bold mb-1">{{ $sched->subject->name }}</h5>
                    <p class="text-muted mb-3">
                        <i class="fas fa-chalkboard-teacher mr-1"></i> Kelas: <strong>{{ $sched->classroom->level }} {{ $sched->classroom->name }}</strong>
                    </p>

                    <div class="dropdown-divider"></div>
                    
                    <div class="d-flex justify-content-between align-items-center mt-3">
                        <span class="text-xs text-muted font-weight-bold text-uppercase">
                            {{ $sched->studyPeriod->name }}
                        </span>

                        @if($sched->today_journal)
                            <button class="btn btn-outline-success btn-sm rounded-pill px-3" disabled>
                                <i class="fas fa-check mr-1"></i> Terkirim
                            </button>
                        @else
                            <a href="{{ route('teacher-journal.create', $sched->id) }}" class="btn btn-primary btn-sm rounded-pill px-4 shadow-sm">
                                <i class="fas fa-pen-fancy mr-1"></i> Isi Jurnal
                            </a>
                        @endif
                    </div>
                </div>
            </div>
        </div>

    @empty
        {{-- EMPTY STATE: TAMPILAN KOSONG YANG LEBIH HIDUP --}}
        <div class="col-12">
            <div class="card shadow-none bg-transparent text-center py-5">
                <div class="card-body">
                    {{-- Ilustrasi Ikon --}}
                    <div class="mb-4">
                        <span class="fa-stack fa-3x">
                            <i class="fas fa-circle fa-stack-2x text-light"></i>
                            <i class="fas fa-calendar-check fa-stack-1x text-success" style="opacity: 0.8;"></i>
                        </span>
                    </div>
                    
                    <h3 class="font-weight-bold text-dark">Jadwal Kosong Hari Ini!</h3>
                    <p class="text-muted text-lg mb-4">
                        Tidak ada jam mengajar untuk hari <strong>{{ $todayName }}</strong>.<br>
                        Anda bisa menggunakan waktu ini untuk rekap nilai atau persiapan materi.
                    </p>

                    {{-- Quick Actions (Tombol Pintas) --}}
                    <div class="row justify-content-center">
                        <div class="col-md-3 col-6 mb-2">
                            <a href="{{ route('calendar.index') }}" class="btn btn-outline-primary btn-block rounded-pill bg-white shadow-sm">
                                <i class="far fa-calendar-alt mr-2"></i> Cek Kalender
                            </a>
                        </div>
                        <div class="col-md-3 col-6 mb-2">
                            <a href="{{ route('dashboard') }}" class="btn btn-outline-secondary btn-block rounded-pill bg-white shadow-sm">
                                <i class="fas fa-tachometer-alt mr-2"></i> Dashboard
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endforelse
</div>
@endsection