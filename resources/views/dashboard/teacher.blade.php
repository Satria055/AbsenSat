@extends('layouts.app')
@section('title', 'Dashboard Guru')

@section('content')
<div class="row">
    
    {{-- KOLOM KIRI: Identitas & Absensi Saya --}}
    <div class="col-md-4">
        
        {{-- Card Profil & Absensi --}}
        <div class="card card-widget widget-user shadow-sm mb-3">
            {{-- Header dengan Gradient Primary --}}
            <div class="widget-user-header bg-primary">
                <h5 class="widget-user-username font-weight-bold">{{ auth()->user()->name }}</h5>
                <h6 class="widget-user-desc">NIP: {{ auth()->user()->nip ?? '-' }}</h6>
            </div>
            
            <div class="widget-user-image">
                <img class="img-circle elevation-2 bg-white" 
                     src="{{ auth()->user()->avatar ? asset('storage/'.auth()->user()->avatar) : 'https://ui-avatars.com/api/?name='.urlencode(auth()->user()->name) }}" 
                     alt="User Avatar"
                     style="width: 90px; height: 90px; object-fit: cover;">
            </div>
            
            <div class="card-footer bg-white pt-5">
                <div class="text-center">
                    <p class="mb-2 text-muted">Status Kehadiran Hari Ini:</p>
                    
                    @if($myAttendance)
                        {{-- JIKA SUDAH ABSEN --}}
                        <h2 class="font-weight-bold {{ $myAttendance->status == 'Terlambat' ? 'text-warning' : 'text-success' }}">
                            {{ strtoupper($myAttendance->status) }}
                        </h2>
                        
                        <div class="mt-2">
                            <span class="badge badge-light border px-3 py-2 shadow-sm">
                                <i class="fas fa-clock mr-1 text-muted"></i> 
                                {{ \Carbon\Carbon::parse($myAttendance->check_in_time)->format('H:i') }} WIB
                            </span>
                        </div>

                        {{-- Info Tambahan (Lokasi/Jarak jika ada) --}}
                        <p class="small text-muted mt-2 mb-0">
                            <i class="fas fa-map-marker-alt text-danger mr-1"></i> 
                            {{ $myAttendance->device_info ?? 'Lokasi Sekolah' }}
                        </p>

                    @else
                        {{-- JIKA BELUM ABSEN --}}
                        <h4 class="text-danger font-weight-bold mb-1">BELUM ABSEN</h4>
                        <p class="small text-muted mb-3">Silakan lakukan absensi foto selfie.</p>
                        
                        {{-- Tombol Langsung ke Halaman Selfie --}}
                        <a href="{{ route('teacher-attendance.create') }}" class="btn btn-primary rounded-pill px-4 shadow-sm btn-block">
                            <i class="fas fa-camera mr-2"></i> Absen Masuk Sekarang
                        </a>
                    @endif
                </div>
            </div>
        </div>

        {{-- Widget Wali Kelas (Hanya muncul jika user adalah Wali Kelas) --}}
        @if($myClassroom)
        <div class="card card-outline card-info shadow-sm">
            <div class="card-header border-0">
                <h3 class="card-title font-weight-bold">
                    <i class="fas fa-users mr-1 text-info"></i> Perwalian ({{ $myClassroom->name }})
                </h3>
            </div>
            <div class="card-body p-0">
                <div class="alert alert-light text-center mb-0 text-muted" style="font-size: 11px;">
                    <i class="fas fa-info-circle mr-1"></i> Data berdasarkan Jurnal Guru Hari Ini
                </div>
                <table class="table table-sm table-striped">
                    <tr>
                        <td class="pl-3"><i class="fas fa-check-circle text-success mr-1"></i> Hadir</td>
                        <td class="font-weight-bold text-right pr-3">{{ $homeroomStats->hadir ?? 0 }}</td>
                    </tr>
                    {{-- Jurnal biasanya tidak mencatat Terlambat, tapi S/I/A --}}
                    <tr>
                        <td class="pl-3"><i class="fas fa-file-medical text-info mr-1"></i> Sakit</td>
                        <td class="font-weight-bold text-right pr-3">{{ $homeroomStats->sakit ?? 0 }}</td>
                    </tr>
                    <tr>
                        <td class="pl-3"><i class="fas fa-paper-plane text-warning mr-1"></i> Izin</td>
                        <td class="font-weight-bold text-right pr-3">{{ $homeroomStats->izin ?? 0 }}</td>
                    </tr>
                    <tr>
                        <td class="pl-3"><i class="fas fa-times-circle text-danger mr-1"></i> Alpha</td>
                        <td class="font-weight-bold text-right pr-3 text-danger">{{ $homeroomStats->alpha ?? 0 }}</td>
                    </tr>
                </table>
            </div>
            <div class="card-footer text-center bg-white border-0">
                {{-- Link ini bisa diarahkan ke Rekap Jurnal Kelas (jika ada), atau daftar siswa --}}
                <a href="{{ route('admin.students.index', ['classroom_id' => $myClassroom->id]) }}" class="btn btn-xs btn-default rounded-pill px-3 shadow-sm text-muted">
                    <i class="fas fa-eye mr-1"></i> Lihat Data Siswa
                </a>
            </div>
        </div>
        @endif

    </div>

    {{-- KOLOM KANAN: Jadwal Mengajar --}}
    <div class="col-md-8">
        <div class="card card-outline card-success shadow-sm h-100">
            <div class="card-header border-0">
                <h3 class="card-title font-weight-bold">
                    <i class="fas fa-chalkboard-teacher mr-2 text-success"></i> Jadwal Mengajar Hari Ini
                </h3>
                <div class="card-tools">
                    <span class="badge badge-success px-3 py-1">{{ \Carbon\Carbon::parse($todayDate)->isoFormat('dddd, D MMMM Y') }}</span>
                </div>
            </div>
            <div class="card-body table-responsive p-0">
                <table class="table table-hover table-striped text-nowrap">
                    <thead class="bg-light">
                        <tr>
                            <th width="10%" class="text-center">Jam</th>
                            <th width="20%">Waktu</th>
                            <th width="15%">Kelas</th>
                            <th>Mata Pelajaran</th>
                            <th class="text-center" width="15%">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($mySchedules as $jadwal)
                        <tr>
                            <td class="align-middle font-weight-bold text-center text-muted">
                                {{ $jadwal->studyPeriod->name ?? $loop->iteration }}
                            </td>
                            <td class="align-middle">
                                <i class="far fa-clock text-muted mr-1 text-xs"></i>
                                {{ \Carbon\Carbon::parse($jadwal->studyPeriod->start_time)->format('H:i') }} - 
                                {{ \Carbon\Carbon::parse($jadwal->studyPeriod->end_time)->format('H:i') }}
                            </td>
                            <td class="align-middle">
                                <span class="badge badge-info px-2">{{ $jadwal->classroom->name }}</span>
                            </td>
                            <td class="align-middle font-weight-bold text-dark">
                                {{ $jadwal->subject->name }}
                            </td>
                            <td class="text-center align-middle">
                                {{-- Tombol Isi Jurnal --}}
                                <a href="{{ route('teacher-journal.create', $jadwal->id) }}" class="btn btn-sm btn-primary rounded-pill px-3 shadow-sm">
                                    <i class="fas fa-pen-fancy mr-1"></i> Isi Jurnal
                                </a>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center py-5">
                                <div class="text-muted">
                                    <i class="fas fa-mug-hot fa-3x mb-3 text-gray-300"></i>
                                    <p class="mb-0">Tidak ada jadwal mengajar hari ini.</p>
                                    <small>Nikmati waktu istirahat Anda!</small>
                                </div>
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