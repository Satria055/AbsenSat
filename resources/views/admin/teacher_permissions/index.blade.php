@extends('layouts.app')

@section('title', 'Approval Izin Guru')

@section('content')
<div class="row">
    <div class="col-12">
        
        {{-- Alert Success --}}
        @if(session('success'))
        <div class="alert alert-success alert-dismissible">
            <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
            <h5><i class="icon fas fa-check"></i> Berhasil!</h5>
            {{ session('success') }}
        </div>
        @endif

        {{-- ========================================================= --}}
        {{-- BAGIAN FILTER (UI/UX DIPERBAIKI) --}}
        {{-- ========================================================= --}}
        @php
            // Logika Buka Filter: Jika ada filter Status ATAU Waktu bukan saat ini
            $isFiltered = (request('status') || 
                           (request('month', date('m')) != date('m')) || 
                           (request('year', date('Y')) != date('Y')));
        @endphp

        <div class="card card-outline card-primary {{ $isFiltered ? '' : 'collapsed-card' }} mb-4">
            <div class="card-header">
                <h3 class="card-title">
                    <i class="fas fa-filter mr-1"></i> Filter Data
                    
                    {{-- Badge Periode --}}
                    <span class="badge badge-info ml-2" style="font-size: 0.8rem">
                        <i class="far fa-calendar-alt mr-1"></i> 
                        {{ \Carbon\Carbon::create()->month($month)->isoFormat('MMMM') }} {{ $year }}
                    </span>

                    {{-- Badge Status --}}
                    @if(request('status'))
                        @php
                            $statusLabel = request('status') == 'pending' ? 'Pending' : (request('status') == 'approved' ? 'Disetujui' : 'Ditolak');
                            $statusClass = request('status') == 'pending' ? 'warning' : (request('status') == 'approved' ? 'success' : 'danger');
                        @endphp
                        <span class="badge badge-{{ $statusClass }} ml-1" style="font-size: 0.8rem">
                            Status: {{ $statusLabel }}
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
                <form method="GET" action="{{ route('admin.teacher-permissions.index') }}" id="filterForm">
                    <div class="row align-items-end">
                        
                        {{-- Filter Waktu --}}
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

                        <div class="col-md-2 mb-3">
                            <label for="filterYear" class="d-block text-muted">Tahun:</label>
                            <select id="filterYear" name="year" class="form-control" onchange="this.form.submit()">
                                @for($y=date('Y'); $y>=2020; $y--)
                                    <option value="{{ $y }}" {{ $year == $y ? 'selected' : '' }}>{{ $y }}</option>
                                @endfor
                            </select>
                        </div>

                        {{-- Filter Status --}}
                        <div class="col-md-3 mb-3">
                            <label for="filterStatus" class="d-block text-muted">Status Approval:</label>
                            <select id="filterStatus" name="status" class="form-control" onchange="this.form.submit()">
                                <option value="">-- Semua Status --</option>
                                <option value="pending" {{ $status == 'pending' ? 'selected' : '' }}>Pending (Menunggu)</option>
                                <option value="approved" {{ $status == 'approved' ? 'selected' : '' }}>Disetujui</option>
                                <option value="rejected" {{ $status == 'rejected' ? 'selected' : '' }}>Ditolak</option>
                            </select>
                        </div>

                        <div class="col-md-4 text-right mb-3">
                            @if($isFiltered)
                                <a href="{{ route('admin.teacher-permissions.index') }}" class="btn btn-secondary btn-sm shadow-sm px-3 ml-1 mb-1">
                                    <i class="fas fa-undo mr-1"></i> Reset
                                </a>
                            @endif

                            {{-- TOMBOL BARU --}}
                            <a href="{{ route('admin.teacher-permissions.pdf', request()->all()) }}" target="_blank" class="btn btn-danger btn-sm shadow-sm px-3 ml-1 mb-1">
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
                <h3 class="card-title font-weight-bold">Daftar Permohonan Izin Guru</h3>
                <div class="card-tools">
                    <span class="badge badge-light border px-3 py-2">Total: {{ $permissions->count() }} Data</span>
                </div>
            </div>
            <div class="card-body table-responsive p-0">
                <table class="table table-hover text-nowrap table-striped">
                    <thead class="bg-light">
                        <tr>
                            <th class="pl-4">Tanggal</th>
                            <th>Nama Guru</th>
                            <th>Alasan</th>
                            <th class="text-center">Lampiran</th>
                            <th class="text-center">Tugas Kelas</th>
                            <th class="text-center">Status</th>
                            <th class="text-center" width="150">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($permissions as $p)
                        <tr>
                            <td class="pl-4 align-middle">
                                <span class="text-bold text-dark">{{ \Carbon\Carbon::parse($p->date)->format('d M Y') }}</span>
                            </td>
                            <td class="align-middle">
                                <div class="user-block">
                                    <span class="username ml-0" style="font-size: 1rem;">
                                        {{ $p->user->name }}
                                    </span>
                                    <span class="description ml-0">
                                        NIP: {{ $p->user->nip ?? '-' }}
                                    </span>
                                </div>
                            </td>
                            <td class="align-middle">
                                @if($p->reason == 'S') <span class="badge badge-warning px-2 py-1">SAKIT</span>
                                @elseif($p->reason == 'I') <span class="badge badge-info px-2 py-1">IZIN</span>
                                @elseif($p->reason == 'D') <span class="badge badge-primary px-2 py-1">DINAS</span>
                                @endif
                                <div class="text-muted small mt-1 text-wrap" style="max-width: 200px; line-height: 1.2;">
                                    {{ Str::limit($p->description, 50) }}
                                </div>
                            </td>
                            
                            <td class="text-center align-middle">
                                @if($p->evidence_path)
                                    <a href="{{ asset('storage/' . $p->evidence_path) }}" target="_blank" class="btn btn-xs btn-outline-secondary shadow-sm">
                                        <i class="fas fa-paperclip mr-1"></i> Lihat
                                    </a>
                                @else
                                    <span class="text-muted text-xs">-</span>
                                @endif
                            </td>

                            <td class="text-center align-middle">
                                @if($p->note_for_substitute)
                                    <button type="button" class="btn btn-xs btn-default border" data-toggle="modal" data-target="#modal-task-{{ $p->id }}">
                                        <i class="fas fa-sticky-note text-warning mr-1"></i> Baca Pesan
                                    </button>

                                    {{-- Modal Pesan --}}
                                    <div class="modal fade" id="modal-task-{{ $p->id }}">
                                        <div class="modal-dialog">
                                            <div class="modal-content text-left">
                                                <div class="modal-header bg-light">
                                                    <h5 class="modal-title">Pesan untuk Guru Piket</h5>
                                                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                                                </div>
                                                <div class="modal-body p-4">
                                                    <p class="text-justify mb-0" style="white-space: pre-wrap;">{{ $p->note_for_substitute }}</p>
                                                </div>
                                                <div class="modal-footer bg-light">
                                                    <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal">Tutup</button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @else
                                    <span class="text-muted text-xs font-italic">- Tidak ada -</span>
                                @endif
                            </td>

                            <td class="text-center align-middle">
                                @if($p->status == 'pending')
                                    <span class="badge badge-warning">Menunggu</span>
                                @elseif($p->status == 'approved')
                                    <span class="badge badge-success">Disetujui</span>
                                @else
                                    <span class="badge badge-danger">Ditolak</span>
                                @endif
                            </td>
                            
                            <td class="text-center align-middle">
                                {{-- Ubah flex-column menjadi justify-content-center agar horizontal --}}
                                <div class="d-flex justify-content-center align-items-center">
                                    
                                    {{-- 1. Tombol Approval (Hanya muncul jika status Pending) --}}
                                    @if($p->status == 'pending')
                                        <form action="{{ route('admin.teacher-permissions.approve', $p->id) }}" method="POST" class="d-inline mr-1">
                                            @csrf @method('PATCH')
                                            <input type="hidden" name="status" value="approved">
                                            {{-- Gunakan tooltip title --}}
                                            <button type="submit" class="btn btn-success btn-sm shadow-sm" title="Setujui" onclick="return confirm('Setujui izin ini?')">
                                                <i class="fas fa-check"></i>
                                            </button>
                                        </form>

                                        <form action="{{ route('admin.teacher-permissions.approve', $p->id) }}" method="POST" class="d-inline mr-2 pr-2 border-right">
                                            @csrf @method('PATCH')
                                            <input type="hidden" name="status" value="rejected">
                                            <button type="submit" class="btn btn-outline-danger btn-sm shadow-sm" title="Tolak" onclick="return confirm('Tolak izin ini?')">
                                                <i class="fas fa-times"></i>
                                            </button>
                                        </form>
                                    @endif

                                    {{-- 2. Tombol Edit & Hapus (Selalu Muncul) --}}
                                    {{-- Beri margin-right (mr-1) agar ada jarak dengan tombol hapus --}}
                                    <a href="{{ route('admin.teacher-permissions.edit', $p->id) }}" class="btn btn-warning btn-sm mr-1 shadow-sm" title="Edit">
                                        <i class="fas fa-edit text-white"></i>
                                    </a>

                                    <form action="{{ route('admin.teacher-permissions.destroy', $p->id) }}" method="POST" class="delete-form d-inline">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm shadow-sm" title="Hapus">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>

                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection