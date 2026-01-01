@extends('layouts.app')

@section('title', 'Data Perizinan Siswa')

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
        {{-- BAGIAN FILTER IZIN (UI/UX DIPERBAIKI) --}}
        {{-- ========================================================= --}}
        @php
            // Logika Buka Filter: Jika ada filter Status, Kelas, ATAU Waktu bukan saat ini
            $isFiltered = (request('status') || 
                           request('classroom_id') || 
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

                    {{-- Badge Kelas --}}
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
                <form method="GET" action="{{ route('admin.permissions.index') }}" id="filterForm">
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
                            <label for="filterStatus" class="d-block text-muted">Status:</label>
                            <select id="filterStatus" name="status" class="form-control" onchange="this.form.submit()">
                                <option value="">-- Semua Status --</option>
                                <option value="pending" {{ $status == 'pending' ? 'selected' : '' }}>Pending (Menunggu)</option>
                                <option value="approved" {{ $status == 'approved' ? 'selected' : '' }}>Disetujui</option>
                                <option value="rejected" {{ $status == 'rejected' ? 'selected' : '' }}>Ditolak</option>
                            </select>
                        </div>

                        {{-- Tombol Reset --}}
                        <div class="col-md-4 text-right mb-3">
                            @if($isFiltered)
                                <a href="{{ route('admin.permissions.index') }}" class="btn btn-secondary btn-sm shadow-sm px-3 py-2" style="border-radius: 50px;">
                                    <i class="fas fa-undo mr-1"></i> Reset Filter
                                </a>
                            @endif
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
            <div class="card-header bg-white border-0 pt-4">
                <h3 class="card-title font-weight-bold">Daftar Pengajuan Izin</h3>
                <div class="card-tools">
                    <span class="badge badge-light border px-3 py-2">Total: {{ $permissions->count() }} Data</span>
                </div>
            </div>
            
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover text-nowrap table-striped">
                        <thead class="bg-light">
                            <tr>
                                <th class="pl-4">Tanggal</th>
                                <th>Siswa</th>
                                <th>Alasan</th>
                                <th>Bukti</th>
                                <th>Status</th>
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
                                            {{ $p->student->name }}
                                        </span>
                                        <span class="description ml-0">
                                            {{ $p->student->classroom->level ?? '' }} {{ $p->student->classroom->name ?? '-' }}
                                        </span>
                                    </div>
                                </td>
                                <td class="align-middle">
                                    @if($p->reason == 'S')
                                        <span class="badge badge-warning px-2 py-1">SAKIT</span>
                                    @else
                                        <span class="badge badge-info px-2 py-1">IZIN</span>
                                    @endif
                                    <div class="text-muted small mt-1 text-wrap" style="max-width: 200px; line-height: 1.2;">
                                        {{ Str::limit($p->description, 50) }}
                                    </div>
                                </td>
                                <td class="align-middle">
                                    @if($p->evidence_path)
                                        <a href="{{ asset('storage/' . $p->evidence_path) }}" target="_blank" class="btn btn-xs btn-outline-primary shadow-sm px-2">
                                            <i class="fas fa-image mr-1"></i> Lihat Bukti
                                        </a>
                                    @else
                                        <span class="text-muted small text-italic">Tidak ada</span>
                                    @endif
                                </td>
                                <td class="align-middle">
                                    @if($p->status == 'pending')
                                        <span class="badge badge-warning">Menunggu</span>
                                    @elseif($p->status == 'approved')
                                        <span class="badge badge-success">Disetujui</span>
                                        <div class="small text-muted mt-1">oleh {{ $p->approver->name ?? 'Admin' }}</div>
                                    @else
                                        <span class="badge badge-danger">Ditolak</span>
                                        <div class="small text-muted mt-1">oleh {{ $p->approver->name ?? 'Admin' }}</div>
                                    @endif
                                </td>
                                
                                <td class="text-center align-middle">
                                    
                                        {{-- Tombol Edit & Hapus selalu muncul --}}
                                        <a href="{{ route('admin.permissions.edit', $p->id) }}" class="btn btn-warning btn-xs mr-1" title="Edit">
                                            <i class="fas fa-edit text-white"></i>
                                        </a>
                                        <form action="{{ route('admin.permissions.destroy', $p->id) }}" method="POST" class="delete-form d-inline">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm" title="Hapus">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    

                                    {{-- Tombol Approval (Hanya jika Pending) --}}
                                    @if($p->status == 'pending')
                                        <div class="mt-2">
                                            <form action="{{ route('admin.permissions.approve', $p->id) }}" method="POST" class="d-inline">
                                                @csrf @method('PATCH')
                                                <input type="hidden" name="status" value="approved">
                                                <button class="btn btn-xs btn-success shadow-sm mr-1" title="Terima" onclick="return confirm('Setujui izin ini? Absensi akan otomatis tercatat.')">
                                                    <i class="fas fa-check mr-1"></i> Terima
                                                </button>
                                            </form>
                                            <form action="{{ route('admin.permissions.approve', $p->id) }}" method="POST" class="d-inline">
                                                @csrf @method('PATCH')
                                                <input type="hidden" name="status" value="rejected">
                                                <button class="btn btn-xs btn-outline-danger shadow-sm" title="Tolak" onclick="return confirm('Tolak izin ini?')">
                                                    <i class="fas fa-times mr-1"></i> Tolak
                                                </button>
                                            </form>
                                        </div>
                                    @endif
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="6" class="text-center py-5 text-muted">
                                    <img src="https://cdni.iconscout.com/illustration/premium/thumb/empty-state-2130362-1800926.png" alt="Empty" style="width: 150px; opacity: 0.5;">
                                    <p class="mt-2">Tidak ada data perizinan yang sesuai filter.</p>
                                </td>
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