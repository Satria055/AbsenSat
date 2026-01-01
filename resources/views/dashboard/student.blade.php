@extends('layouts.app')
@section('title', 'Dashboard Siswa')

@section('content')
<div class="row justify-content-center"> {{-- Center agar lebih rapi --}}
    <div class="col-md-6">
        <div class="card card-primary card-outline shadow-sm">
            <div class="card-body text-center">
                
                {{-- Foto Profil --}}
                <img src="{{ auth()->user()->avatar ? asset('storage/'.auth()->user()->avatar) : 'https://ui-avatars.com/api/?name='.urlencode(auth()->user()->name) }}" 
                     class="profile-user-img img-fluid img-circle mb-3 shadow-sm"
                     style="width: 100px; height: 100px; object-fit: cover;">
                
                <h3 class="font-weight-bold">{{ auth()->user()->name }}</h3>
                <p class="text-muted mb-4">{{ auth()->user()->classroom->name ?? 'Belum ada kelas' }}</p>
                
                {{-- === BARU: RINGKASAN BULANAN === --}}
                <div class="row mb-4 border-top border-bottom py-3">
                    <div class="col-3 border-right">
                        <h5 class="text-success font-weight-bold mb-0">{{ $recapBulanIni->hadir ?? 0 }}</h5>
                        <small class="text-muted text-uppercase" style="font-size: 10px;">Hadir</small>
                    </div>
                    <div class="col-3 border-right">
                        <h5 class="text-warning font-weight-bold mb-0">{{ $recapBulanIni->telat ?? 0 }}</h5>
                        <small class="text-muted text-uppercase" style="font-size: 10px;">Telat</small>
                    </div>
                    <div class="col-3 border-right">
                        <h5 class="text-info font-weight-bold mb-0">{{ $recapBulanIni->izin ?? 0 }}</h5>
                        <small class="text-muted text-uppercase" style="font-size: 10px;">Izin</small>
                    </div>
                    <div class="col-3">
                        <h5 class="text-danger font-weight-bold mb-0">{{ $recapBulanIni->alpha ?? 0 }}</h5>
                        <small class="text-muted text-uppercase" style="font-size: 10px;">Alpha</small>
                    </div>
                </div>
                {{-- ============================== --}}

                <h5 class="text-left font-weight-bold ml-1 mb-3">Status Hari Ini</h5>
                
                <div>
                    @if($attendance)
                        @if($attendance->status == 'Hadir')
                            <div class="alert alert-success shadow-sm border-0">
                                <h1 class="mb-2"><i class="fas fa-check-circle"></i> HADIR</h1>
                                <p class="mb-0">Masuk Pukul: <strong>{{ \Carbon\Carbon::parse($attendance->check_in_time)->format('H:i') }}</strong></p>
                            </div>
                        @elseif($attendance->status == 'Terlambat')
                            <div class="alert alert-danger shadow-sm border-0">
                                <h1 class="mb-2"><i class="fas fa-exclamation-triangle"></i> TERLAMBAT</h1>
                                <p class="mb-0">Masuk Pukul: <strong>{{ \Carbon\Carbon::parse($attendance->check_in_time)->format('H:i') }}</strong></p>
                            </div>
                        @else
                            <div class="alert alert-info shadow-sm border-0">
                                <h1><i class="fas fa-info-circle"></i> {{ strtoupper($attendance->status) }}</h1>
                                <p>Tercatat melalui Sistem</p>
                            </div>
                        @endif
                    @elseif($permission)
                        <div class="alert alert-warning shadow-sm border-0 text-white">
                            <h4><i class="fas fa-clock"></i> Menunggu Persetujuan</h4>
                            <p>Permohonan {{ $permission->reason == 'S' ? 'Sakit' : 'Izin' }} Anda sedang diproses.</p>
                        </div>
                    @else
                        <div class="alert alert-secondary shadow-sm border-0">
                            <h4><i class="fas fa-question-circle"></i> Belum Absen</h4>
                            <p class="mb-3">Anda belum melakukan scan absensi hari ini.</p>
                            
                            <a href="{{ route('permissions.create') }}" class="btn btn-warning btn-block rounded-pill text-white font-weight-bold">
                                <i class="fas fa-paper-plane mr-1"></i> Ajukan Izin / Sakit
                            </a>
                        </div>
                    @endif
                </div>

            </div>
        </div>
    </div>
</div>
@endsection