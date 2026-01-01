@extends('layouts.app')
@section('title', 'Data Siswa')

@section('content')
<div class="row">
    <div class="col-12">
        
        {{-- FILTER DATA --}}
        <div class="card card-outline card-primary mb-4 shadow-sm">
            <div class="card-header">
                <h3 class="card-title font-weight-bold">
                    <i class="fas fa-filter mr-1"></i> 
                    @role('admin') Filter Data Siswa @else Data Kelas Perwalian @endrole
                    
                    @if(request('classroom_id'))
                        @php
                            $selectedClass = $classrooms->firstWhere('id', request('classroom_id'));
                        @endphp
                        <span class="badge badge-warning ml-2" style="font-size: 0.85rem">
                            Kelas: {{ $selectedClass ? $selectedClass->level . ' ' . $selectedClass->name : 'Unknown' }}
                        </span>
                    @endif
                </h3>
            </div>
            <div class="card-body bg-light">
                <form method="GET" action="{{ route('admin.students.index') }}">
                    <div class="row align-items-center">
                        <div class="col-md-10">
                            {{-- ADMIN: Pilihan Kelas (Radio Button Style) --}}
                            @role('admin')
                                <div class="d-flex flex-wrap" style="max-height: 150px; overflow-y: auto;">
                                    <input type="radio" id="all_class" name="classroom_id" value="" 
                                        class="filter-radio" 
                                        onchange="this.form.submit()"
                                        {{ request('classroom_id') == '' ? 'checked' : '' }}>
                                    <label for="all_class" class="filter-card shadow-sm mr-2 mb-2 bg-white">
                                        Semua
                                    </label>
        
                                    @foreach($classrooms as $c)
                                        <input type="radio" id="class_{{ $c->id }}" name="classroom_id" value="{{ $c->id }}" 
                                            class="filter-radio"
                                            onchange="this.form.submit()"
                                            {{ request('classroom_id') == $c->id ? 'checked' : '' }}>
                                        
                                        <label for="class_{{ $c->id }}" class="filter-card shadow-sm mr-2 mb-2 bg-white">
                                            {{ $c->level }} {{ $c->name }}
                                        </label>
                                    @endforeach
                                </div>
                            @endrole

                            {{-- GURU: Info Statis --}}
                            @role('guru')
                                @if(request('classroom_id'))
                                    <div class="alert alert-info border-0 shadow-sm">
                                        <i class="fas fa-info-circle mr-2"></i> 
                                        Menampilkan data siswa kelas perwalian: <strong>{{ $selectedClass->name ?? '-' }}</strong>.
                                        <input type="hidden" name="classroom_id" value="{{ request('classroom_id') }}">
                                    </div>
                                @else
                                    <div class="alert alert-danger border-0 shadow-sm">
                                        <i class="fas fa-exclamation-triangle mr-2"></i> Anda belum ditugaskan sebagai Wali Kelas.
                                    </div>
                                @endif
                            @endrole
                        </div>
    
                        <div class="col-md-2 text-right">
                            @if(request('classroom_id'))
                                <div class="d-flex flex-column">
                                    @role('admin')
                                    <a href="{{ route('admin.students.index') }}" class="btn btn-secondary btn-block shadow-sm mb-2">
                                        <i class="fas fa-undo mr-1"></i> Reset
                                    </a>
                                    @endrole
                                    
                                    <a href="{{ route('admin.students.print-all', ['classroom_id' => request('classroom_id')]) }}" 
                                       target="_blank" 
                                       class="btn btn-success btn-block shadow-sm font-weight-bold">
                                        <i class="fas fa-print mr-1"></i> Cetak QR
                                    </a>
                                </div>
                            @endif
                        </div>
                    </div>
                </form>
            </div>
        </div>

        {{-- TABEL DATA --}}
        <div class="card card-outline card-primary shadow-sm">
            <div class="card-header border-0">
                <h3 class="card-title font-weight-bold">
                    <i class="fas fa-users mr-2"></i> Daftar Siswa Aktif
                </h3>
                <div class="card-tools">
                    @role('admin')
                    <div class="btn-group">
                        <button type="button" class="btn btn-success btn-sm rounded-pill px-3 shadow-sm mr-2" data-toggle="modal" data-target="#modalImport">
                            <i class="fas fa-file-excel mr-1"></i> Import Excel
                        </button>
                        <a href="{{ route('admin.students.create') }}" class="btn btn-primary btn-sm rounded-pill px-3 shadow-sm">
                            <i class="fas fa-user-plus mr-1"></i> Tambah Siswa
                        </a>
                    </div>
                    @endrole
                </div>
            </div>
            
            <div class="card-body">
                <table class="table table-hover table-striped datatable text-nowrap w-100">
                    <thead class="bg-light">
                        <tr>
                            <th class="text-center" width="5%">No</th>
                            <th class="text-center" width="60px">Foto</th>
                            <th class="text-center">NIS</th>
                            <th>Nama Lengkap</th>
                            <th class="text-center">Kelas</th>
                            <th class="text-center">L/P</th>
                            <th class="text-center">Status</th>
                            <th class="text-center" width="120px">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($students as $siswa)
                        <tr>
                            <td class="text-center align-middle">{{ $loop->iteration }}</td>
                            <td class="text-center align-middle">
                                @if($siswa->avatar)
                                    <img src="{{ asset('storage/' . $siswa->avatar) }}" class="img-circle elevation-1" style="width: 35px; height: 35px; object-fit: cover;">
                                @else
                                    <img src="https://ui-avatars.com/api/?name={{ urlencode($siswa->name) }}" class="img-circle elevation-1" style="width: 35px; height: 35px;">
                                @endif
                            </td>
                            <td class="text-center align-middle font-weight-bold">{{ $siswa->nis }}</td>
                            <td class="align-middle">{{ $siswa->name }}</td>
                            
                            <td class="text-center align-middle">
                                @if($siswa->classroom)
                                    <span class="badge badge-info font-weight-normal px-2">{{ $siswa->classroom->level }} {{ $siswa->classroom->name }}</span>
                                @else
                                    <span class="badge badge-danger">No Class</span>
                                @endif
                            </td>
                            
                            <td class="text-center align-middle">{{ $siswa->gender }}</td>
                            
                            <td class="text-center align-middle">
                                <span class="badge badge-{{ $siswa->is_active ? 'success' : 'secondary' }} px-2">
                                    {{ $siswa->is_active ? 'Aktif' : 'Nonaktif' }}
                                </span>
                            </td>
                            
                            <td class="text-center align-middle">
                                {{-- Detail (Semua Bisa Akses) --}}
                                <a href="{{ route('admin.students.show', $siswa->id) }}" class="btn btn-info btn-sm shadow-sm mr-1" title="Lihat Profil">
                                    <i class="fas fa-eye"></i>
                                </a>

                                {{-- Edit & Delete (Hanya Admin) --}}
                                @role('admin')
                                    <a href="{{ route('admin.students.edit', $siswa->id) }}" class="btn btn-warning btn-sm shadow-sm mr-1" title="Edit">
                                        <i class="fas fa-edit text-white"></i>
                                    </a>
                                    
                                    <form action="{{ route('admin.students.destroy', $siswa->id) }}" method="POST" class="delete-form d-inline">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm shadow-sm" title="Hapus">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                @endrole
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
{{-- MODAL IMPORT SISWA --}}
<div class="modal fade" id="modalImport">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-success text-white">
                <h5 class="modal-title"><i class="fas fa-file-excel mr-2"></i> Import Data Siswa</h5>
                <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
            </div>
            <form action="{{ route('admin.students.import') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-body">
                    <div class="callout callout-info border-info bg-light">
                        <p class="mb-0 text-dark small">
                        <i class="fas fa-info-circle mr-1"></i> Pastikan format Excel sesuai template.
                        <br>Kolom Wajib: <b>nis, nama_lengkap, tingkat, kelas, lp</b>
                        </p>
                    </div>
                    
                    <div class="form-group">
                        <label>Pilih File Excel (.xlsx)</label>
                        <div class="custom-file">
                            <input type="file" name="file" class="custom-file-input" id="importFile" required accept=".xlsx, .xls">
                            <label class="custom-file-label" for="importFile">Browse...</label>
                        </div>
                    </div>
                </div>
                <div class="modal-footer bg-light">
                    <a href="{{ asset('templates/template_siswa.xlsx') }}" class="btn btn-outline-secondary btn-sm mr-auto" download>
                        <i class="fas fa-download mr-1"></i> Download Template
                    </a>
                    <button type="submit" class="btn btn-success">Import Sekarang</button>
                </div>
            </form>
        </div>
    </div>
</div>
@push('scripts')
<script>
    // Agar nama file muncul saat dipilih
    $('.custom-file-input').on('change', function() {
        let fileName = $(this).val().split('\\').pop();
        $(this).next('.custom-file-label').addClass("selected").html(fileName);
    });
</script>
@endpush
@endsection