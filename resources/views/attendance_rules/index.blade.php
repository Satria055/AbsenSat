@extends('layouts.app')

@section('title', 'Aturan Jam Absensi')

@section('content')
<div class="row">
    <div class="col-12">
        
        {{-- Info Banner Modern --}}
        <div class="callout callout-info shadow-sm mb-4 bg-white">
            <div class="d-flex align-items-center">
                <div class="mr-3">
                    <i class="fas fa-info-circle fa-2x text-info"></i>
                </div>
                <div>
                    <h5 class="font-weight-bold mb-1 text-dark">Informasi Aturan Jam</h5>
                    <p class="mb-0 text-secondary">
                        Aturan ini menentukan logika status <strong>(Hadir/Terlambat)</strong> secara otomatis saat scan dilakukan. 
                        Pastikan jam diatur dengan benar untuk setiap hari.
                    </p>
                </div>
            </div>
        </div>

        <div class="card card-primary card-outline card-outline-tabs shadow-sm">
            <div class="card-header p-0 border-bottom-0">
                <ul class="nav nav-tabs" id="custom-tabs-four-tab" role="tablist">
                    {{-- Tab Siswa --}}
                    <li class="nav-item">
                        <a class="nav-link active" id="tab-siswa-link" data-toggle="pill" href="#tab-siswa" role="tab" aria-controls="tab-siswa" aria-selected="true">
                            <i class="fas fa-user-graduate mr-2"></i> Jam Siswa
                        </a>
                    </li>
                    {{-- Tab Guru --}}
                    <li class="nav-item">
                        <a class="nav-link" id="tab-guru-link" data-toggle="pill" href="#tab-guru" role="tab" aria-controls="tab-guru" aria-selected="false">
                            <i class="fas fa-chalkboard-teacher mr-2"></i> Jam Guru
                        </a>
                    </li>
                </ul>
            </div>
            
            <div class="card-body p-0">
                <div class="tab-content" id="custom-tabs-four-tabContent">
                    
                    {{-- Konten Tab Siswa --}}
                    <div class="tab-pane fade show active" id="tab-siswa" role="tabpanel" aria-labelledby="tab-siswa-link">
                        @include('attendance_rules.table', ['rules' => $rulesSiswa, 'bg' => 'info'])
                    </div>
                    
                    {{-- Konten Tab Guru --}}
                    <div class="tab-pane fade" id="tab-guru" role="tabpanel" aria-labelledby="tab-guru-link">
                        @if($rulesGuru->isEmpty())
                            <div class="text-center py-5 text-muted">
                                <i class="fas fa-exclamation-triangle fa-3x mb-3 text-warning"></i>
                                <h5>Belum ada aturan jam untuk Guru.</h5>
                                <p>Silakan hubungi Super Admin untuk generate data awal.</p>
                            </div>
                        @else
                            {{-- Mengirim warna 'purple' (custom class atau primary) --}}
                            @include('attendance_rules.table', ['rules' => $rulesGuru, 'bg' => 'primary'])
                        @endif
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>
@endsection