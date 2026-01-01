@extends('layouts.app')
@section('title', 'Dashboard Admin')

@section('content')

{{-- 1. STAT CARDS --}}
<div class="row">
    <div class="col-lg-3 col-6">
        <a href="{{ route('admin.teachers.index') }}" class="text-decoration-none">
            <div class="small-box card-soft-primary shadow-sm">
                <div class="inner"><h3 class="text-white">{{ $totalGuru }}</h3><p class="text-white">Total Guru</p></div>
                <div class="icon"><i class="fas fa-chalkboard-teacher text-white-50"></i></div>
            </div>
        </a>
    </div>
    <div class="col-lg-3 col-6">
        <a href="{{ route('admin.students.index') }}" class="text-decoration-none">
            <div class="small-box card-soft-success shadow-sm">
                <div class="inner"><h3 class="text-white">{{ $totalSiswa }}</h3><p class="text-white">Total Siswa</p></div>
                <div class="icon"><i class="fas fa-user-graduate text-white-50"></i></div>
            </div>
        </a>
    </div>
    <div class="col-lg-3 col-6">
        <a href="{{ route('admin.classrooms.index') }}" class="text-decoration-none">
            <div class="small-box card-soft-warning shadow-sm">
                <div class="inner"><h3 class="text-white">{{ $totalKelas }}</h3><p class="text-white">Total Kelas</p></div>
                <div class="icon"><i class="fas fa-door-open text-white-50"></i></div>
            </div>
        </a>
    </div>
    <div class="col-lg-3 col-6">
        <a href="{{ route('admin.subjects.index') }}" class="text-decoration-none">
            <div class="small-box card-soft-danger shadow-sm">
                <div class="inner"><h3 class="text-white">{{ $totalMapel }}</h3><p class="text-white">Mata Pelajaran</p></div>
                <div class="icon"><i class="fas fa-book text-white-50"></i></div>
            </div>
        </a>
    </div>
</div>

<div class="row">
    
    {{-- KOLOM KIRI --}}
    <div class="col-lg-8">
        
        {{-- Grafik Tren --}}
        <div class="card card-outline card-primary shadow-sm mb-4">
            <div class="card-header border-0">
                <h3 class="card-title font-weight-bold"><i class="fas fa-chart-line mr-2 text-primary"></i> Tren Kehadiran</h3>
            </div>
            <div class="card-body">
                <div style="position: relative; height: 300px; width: 100%;">
                    <canvas id="attendanceTrendChart"></canvas>
                </div>
            </div>
        </div>

        {{-- Tabel Siswa Terlambat --}}
        <div class="card card-outline card-danger shadow-sm">
            <div class="card-header border-0">
                <h3 class="card-title font-weight-bold text-danger">
                    <i class="fas fa-user-clock mr-2"></i> Siswa Terlambat Hari Ini
                </h3>
                <div class="card-tools">
                    <a href="{{ route('admin.gate.index') }}" class="btn btn-tool btn-sm">Lihat Semua</a>
                </div>
            </div>
            <div class="card-body p-0">
                <table class="table table-striped table-valign-middle">
                    <thead>
                    <tr>
                        <th>Siswa</th>
                        <th>Jam Masuk</th>
                        <th>Kelas</th>
                    </tr>
                    </thead>
                    <tbody>
                    @forelse($latestLateStudents as $late)
                    <tr>
                        <td>
                            <div class="d-flex align-items-center">
                                @if($late->user->avatar)
                                    <img src="{{ asset('storage/'.$late->user->avatar) }}" class="img-circle mr-2" style="width: 30px; height: 30px; object-fit: cover;">
                                @else
                                    <img src="https://ui-avatars.com/api/?name={{ urlencode($late->user->name) }}" class="img-circle mr-2" style="width: 30px; height: 30px;">
                                @endif
                                {{ Str::limit($late->user->name, 20) }}
                            </div>
                        </td>
                        <td class="text-danger font-weight-bold">
                            {{ \Carbon\Carbon::parse($late->check_in_time)->format('H:i') }}
                        </td>
                        <td>
                            <span class="badge badge-info">{{ $late->user->classroom->name ?? '-' }}</span>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="3" class="text-center text-muted py-3">Tidak ada siswa terlambat hari ini. Bagus!</td>
                    </tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    </div>

    {{-- KOLOM KANAN --}}
    <div class="col-lg-4">
        
        {{-- Grafik Pie --}}
        <div class="card card-outline card-info shadow-sm mb-4">
            <div class="card-header border-0 pb-1">
                <h3 class="card-title font-weight-bold"><i class="fas fa-chart-pie mr-2 text-info"></i> Absensi Siswa</h3>
            </div>
            <div class="card-body pt-0">
                <div class="row align-items-center">
                    <div class="col-7">
                        <div style="position: relative; height: 160px; width: 100%;">
                            <canvas id="todayStatusChart"></canvas>
                        </div>
                    </div>
                    <div class="col-5 pl-0">
                        <ul class="list-unstyled text-sm mb-0">
                            <li class="mb-1"><i class="fas fa-circle text-success text-xs"></i> Hadir: <b>{{ $hadirToday }}</b></li>
                            <li class="mb-1"><i class="fas fa-circle text-warning text-xs"></i> Telat: <b>{{ $telatToday }}</b></li>
                            <li class="mb-1"><i class="fas fa-circle text-info text-xs"></i> Izin: <b>{{ $izinToday }}</b></li>
                            <li class="mb-1"><i class="fas fa-circle text-danger text-xs"></i> Alpha: <b>{{ $alphaToday }}</b></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>

        {{-- Monitoring Guru --}}
        <div class="card shadow-sm bg-gradient-primary">
            <div class="card-header border-0">
                <h3 class="card-title"><i class="fas fa-chalkboard-teacher mr-2"></i> Kehadiran Guru</h3>
            </div>
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center border-bottom pb-2 mb-2">
                    <span class="text-lg">Total Guru</span>
                    <span class="text-xl font-weight-bold">{{ $totalGuru }}</span>
                </div>
                
                <div class="row text-center mt-3">
                    <div class="col-6 border-right">
                        <h5 class="mb-0 font-weight-bold">{{ $totalGuruHadir }}</h5>
                        <small class="text-white-50">Hadir</small>
                    </div>
                    <div class="col-6">
                        <h5 class="mb-0 font-weight-bold text-warning">{{ $totalGuruTelat }}</h5>
                        <small class="text-white-50">Terlambat</small>
                    </div>
                </div>

                <a href="{{ route('admin.teacher-attendance.index') }}" class="btn btn-light btn-block btn-sm mt-3 text-primary font-weight-bold rounded-pill">
                    Lihat Detail Guru <i class="fas fa-arrow-circle-right ml-1"></i>
                </a>
            </div>
        </div>

        {{-- Akses Cepat --}}
        <div class="card shadow-sm mt-3">
            <div class="card-body p-3">
                <h6 class="text-muted font-weight-bold mb-3">Akses Cepat</h6>
                <a href="{{ route('admin.gate.scanner') }}" target="_blank" class="btn btn-outline-danger btn-block text-left mb-2">
                    <i class="fas fa-qrcode mr-2"></i> Buka Scanner Gerbang
                </a>
                <a href="{{ route('admin.permissions.index') }}" class="btn btn-outline-warning btn-block text-left">
                    <i class="fas fa-envelope-open-text mr-2"></i> Cek Pengajuan Izin
                </a>
            </div>
        </div>

    </div>
</div>
@endsection

@push('scripts')
{{-- [FIX 1] Load jQuery Manual (Agar $ dikenali sebelum app.js loading) --}}
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

{{-- [FIX 2] Load Chart.js Manual --}}
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
    // Sekarang aman menggunakan $ karena jQuery sudah di-load di atas
    $(document).ready(function() {
        
        // Konfigurasi Global
        Chart.defaults.font.family = "'Inter', 'Segoe UI', sans-serif";
        Chart.defaults.color = '#6c757d';

        // --- 1. GRAFIK TREN KEHADIRAN (LINE) ---
        var trendCanvas = document.getElementById('attendanceTrendChart');
        if (trendCanvas) {
            var ctxTrend = trendCanvas.getContext('2d');
            
            // Gradient Warna
            var gradientHadir = ctxTrend.createLinearGradient(0, 0, 0, 400);
            gradientHadir.addColorStop(0, 'rgba(32, 201, 151, 0.5)'); 
            gradientHadir.addColorStop(1, 'rgba(32, 201, 151, 0.0)');

            var gradientTelat = ctxTrend.createLinearGradient(0, 0, 0, 400);
            gradientTelat.addColorStop(0, 'rgba(255, 193, 7, 0.5)');
            gradientTelat.addColorStop(1, 'rgba(255, 193, 7, 0.0)');

            new Chart(ctxTrend, {
                type: 'line', 
                data: {
                    labels: @json($chartLabels),
                    datasets: [
                        {
                            label: 'Hadir',
                            backgroundColor: gradientHadir,
                            borderColor: '#20c997',
                            pointBackgroundColor: '#fff',
                            pointBorderColor: '#20c997',
                            borderWidth: 2,
                            data: @json($chartDataHadir),
                            fill: true,
                            tension: 0.3
                        },
                        {
                            label: 'Terlambat',
                            backgroundColor: gradientTelat,
                            borderColor: '#ffc107',
                            pointBackgroundColor: '#fff',
                            pointBorderColor: '#ffc107',
                            borderWidth: 2,
                            data: @json($chartDataTelat),
                            fill: true,
                            tension: 0.3
                        }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: { legend: { display: true } },
                    scales: {
                        y: { beginAtZero: true, suggestedMax: 5 }, 
                        x: { grid: { display: false } }
                    }
                }
            });
        }

        // --- 2. SETUP PIE CHART ---
        var donutCanvas = document.getElementById('todayStatusChart');
        if (donutCanvas) {
            
            let hadir = {{ $hadirToday }};
            let telat = {{ $telatToday }};
            let izin = {{ $izinToday }};
            let alpha = {{ $alphaToday }};
            let belum = {{ $belumAbsen }};
            
            let total = hadir + telat + izin + alpha + belum;

            // Jika data kosong, tampilkan abu-abu
            let dataSet = total === 0 ? [1] : [hadir, telat, izin, alpha, belum];
            let colorSet = total === 0 
                ? ['#e9ecef'] 
                : ['#20c997', '#ffc107', '#17a2b8', '#dc3545', '#adb5bd'];

            new Chart(donutCanvas.getContext('2d'), {
                type: 'doughnut',
                data: {
                    labels: ['Hadir', 'Telat', 'Izin', 'Alpha', 'Belum Absen'],
                    datasets: [{
                        data: dataSet,
                        backgroundColor: colorSet,
                        borderWidth: 0,
                        hoverOffset: 5
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    cutout: '70%',
                    plugins: {
                        legend: { display: false },
                        tooltip: { enabled: total > 0 }
                    }
                }
            });
        }
    });
    // --- 3. REALTIME LISTENER (LARAVEL REVERB) ---
    // Tunggu sebentar agar app.js (Echo) termuat
    setTimeout(() => {
        if (window.Echo) {
            console.log('Menghubungkan ke Reverb...');
            
            // Subscribe ke channel
            window.Echo.channel('dashboard-channel')
                .listen('.scan-event', (e) => {
                    console.log('Data Diterima:', e);
                    
                    // A. Tampilkan Notifikasi Toast (Pojok Kanan Atas)
                    const Toast = Swal.mixin({
                        toast: true,
                        position: 'top-end',
                        showConfirmButton: false,
                        timer: 5000,
                        timerProgressBar: true
                    });

                    let iconType = 'success';
                    let titleText = e.data.status.toUpperCase(); // Default judul (HADIR/TERLAMBAT)

                    if(e.data.status === 'Terlambat') {
                        iconType = 'warning';
                    } else if (e.data.status === 'Pulang') {
                        iconType = 'info';      // Gunakan warna BIRU untuk Pulang
                        titleText = 'SISWA PULANG'; // Judul khusus
                    }
                    
                    // Tampilkan Toast
                    Toast.fire({
                        icon: iconType,
                        title: titleText,
                        text: `${e.data.name} (${e.data.classroom}) - ${e.data.time}`
                    });

                    // B. Update Tabel "Siswa Terlambat" Secara Langsung (Jika status Terlambat)
                    if (e.data.status === 'Terlambat') {
                        let newRow = `
                            <tr class="bg-light-warning animate__animated animate__fadeIn">
                                <td>
                                    <div class="d-flex align-items-center">
                                        <img src="${e.data.avatar ? '/storage/'+e.data.avatar : 'https://ui-avatars.com/api/?name='+encodeURI(e.data.name)}" 
                                             class="img-circle mr-2" style="width: 30px; height: 30px;">
                                        ${e.data.name}
                                    </div>
                                </td>
                                <td class="text-danger font-weight-bold">${e.data.time.substring(0,5)}</td>
                                <td><span class="badge badge-warning">${e.data.classroom}</span></td>
                            </tr>
                        `;
                        // Tambahkan ke baris paling atas tabel
                        $('.table-valign-middle tbody').prepend(newRow);
                    }
                });
        } else {
            console.error("Laravel Echo tidak terdeteksi. Pastikan 'npm run build' sudah dijalankan.");
        }
    }, 1000);
</script>
@endpush