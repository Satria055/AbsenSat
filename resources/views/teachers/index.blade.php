@extends('layouts.app')
@section('title', 'Data Guru')

@section('content')
<div class="row">
    <div class="col-12">
        
        {{-- FILTER CARD --}}
        <div class="card card-outline card-primary {{ request('subject_id') ? '' : 'collapsed-card' }} shadow-sm mb-4">
            <div class="card-header">
                <h3 class="card-title">
                    <i class="fas fa-filter mr-1"></i> Filter Mata Pelajaran
                    @if(request('subject_id'))
                        <span class="badge badge-warning ml-2">{{ $subjects->find(request('subject_id'))->name ?? 'Unknown' }}</span>
                    @endif
                </h3>
                <div class="card-tools">
                    <button type="button" class="btn btn-tool" data-card-widget="collapse">
                        <i class="fas {{ request('subject_id') ? 'fa-minus' : 'fa-plus' }}"></i>
                    </button>
                </div>
            </div>
            <div class="card-body bg-light">
                <form method="GET" action="{{ route('admin.teachers.index') }}">
                    <div class="row align-items-center">
                        <div class="col-md-10">
                            <div class="d-flex flex-wrap" style="max-height: 150px; overflow-y: auto;">
                                {{-- Tombol 'Semua' --}}
                                <input type="radio" id="all_sub" name="subject_id" value="" 
                                    class="filter-radio" 
                                    onchange="this.form.submit()"
                                    {{ request('subject_id') == '' ? 'checked' : '' }}>
                                <label for="all_sub" class="filter-card shadow-sm mr-2 mb-2 bg-white">
                                    Semua
                                </label>

                                @foreach($subjects as $sub)
                                    <input type="radio" id="sub_{{ $sub->id }}" name="subject_id" value="{{ $sub->id }}" 
                                        class="filter-radio"
                                        onchange="this.form.submit()"
                                        {{ request('subject_id') == $sub->id ? 'checked' : '' }}>
                                    
                                    <label for="sub_{{ $sub->id }}" class="filter-card shadow-sm mr-2 mb-2 bg-white">
                                        {{ $sub->name }}
                                    </label>
                                @endforeach
                            </div>
                        </div>

                        <div class="col-md-2 text-right">
                            @if(request('subject_id'))
                                <a href="{{ route('admin.teachers.index') }}" class="btn btn-secondary btn-block shadow-sm">
                                    <i class="fas fa-undo mr-1"></i> Reset
                                </a>
                            @endif
                        </div>
                    </div>
                </form>
            </div>
        </div>

        {{-- TABLE CARD --}}
        <div class="card card-outline card-primary shadow-sm">
            <div class="card-header border-0">
                <h3 class="card-title font-weight-bold">
                    <i class="fas fa-chalkboard-teacher mr-2"></i> Daftar Guru Pengajar
                </h3>
                <div class="card-tools">
                    <div class="btn-group">
                        <button type="button" class="btn btn-success btn-sm rounded-pill px-3 shadow-sm mr-2" data-toggle="modal" data-target="#modalImportGuru">
                            <i class="fas fa-file-excel mr-1"></i> Import Excel
                        </button>
                        <a href="{{ route('admin.teachers.create') }}" class="btn btn-primary btn-sm rounded-pill px-3 shadow-sm">
                            <i class="fas fa-user-plus mr-1"></i> Tambah Guru
                        </a>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <table class="table table-hover table-striped datatable text-nowrap w-100">
                    <thead class="bg-light">
                        <tr>
                            <th class="text-center" width="5%">No</th>
                            <th class="text-center" width="50px">Foto</th>
                            <th>Nama Lengkap</th>
                            <th class="text-center">NIP</th>
                            <th class="text-center">Mapel</th> 
                            <th class="text-center">L/P</th>
                            <th class="text-center">Status</th>
                            <th class="text-center" width="15%">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($teachers as $guru)
                        <tr>
                            <td class="text-center align-middle">{{ $loop->iteration }}</td>
                            <td class="text-center align-middle">
                                @if($guru->avatar)
                                    <img src="{{ asset('storage/' . $guru->avatar) }}" class="img-circle elevation-1" style="width: 35px; height: 35px; object-fit: cover;">
                                @else
                                    <img src="https://ui-avatars.com/api/?name={{ urlencode($guru->name) }}" class="img-circle elevation-1" style="width: 35px; height: 35px;">
                                @endif
                            </td>
                            <td class="align-middle font-weight-bold">{{ $guru->name }}</td>
                            <td class="text-center align-middle">{{ $guru->nip }}</td>
                            
                            <td class="text-center align-middle">
                                @foreach($guru->subjects->take(2) as $sub)
                                    <span class="badge badge-info font-weight-normal">{{ $sub->name }}</span>
                                @endforeach
                                @if($guru->subjects->count() > 2)
                                    <span class="badge badge-secondary">+{{ $guru->subjects->count() - 2 }}</span>
                                @endif
                            </td>

                            <td class="text-center align-middle">{{ $guru->gender }}</td>
                            <td class="text-center align-middle">
                                <span class="badge badge-{{ $guru->is_active ? 'success' : 'secondary' }} px-2 py-1">
                                    {{ $guru->is_active ? 'Aktif' : 'Nonaktif' }}
                                </span>
                            </td>
                            <td class="text-center align-middle">
                                <a href="{{ route('admin.teachers.show', $guru->id) }}" class="btn btn-info btn-sm shadow-sm mr-1" title="Detail">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a href="{{ route('admin.teachers.edit', $guru->id) }}" class="btn btn-warning btn-sm shadow-sm mr-1" title="Edit">
                                    <i class="fas fa-edit text-white"></i>
                                </a>
                                
                                <form action="{{ route('admin.teachers.destroy', $guru->id) }}" method="POST" class="d-inline delete-form">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-danger btn-sm shadow-sm" title="Hapus">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
{{-- MODAL IMPORT GURU --}}
<div class="modal fade" id="modalImportGuru">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-success text-white">
                <h5 class="modal-title"><i class="fas fa-file-excel mr-2"></i> Import Data Guru</h5>
                <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
            </div>
            <form action="{{ route('admin.teachers.import') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-body">
                    <div class="callout callout-info border-info bg-light">
                        <p class="mb-0 text-dark small">
                            <i class="fas fa-info-circle mr-1"></i> Header Excel Wajib: 
                            <b>nip, nama_lengkap, lp</b> <br>
                            (Opsional: no_hp, email)
                        </p>
                    </div>
                    
                    <div class="form-group">
                        <label>File Excel</label>
                        <div class="custom-file">
                            <input type="file" name="file" class="custom-file-input" id="importFileGuru" required accept=".xlsx">
                            <label class="custom-file-label" for="importFileGuru">Pilih file...</label>
                        </div>
                    </div>
                </div>
                <div class="modal-footer bg-light justify-content-between">
                    {{-- Pastikan Anda membuat file template_guru.xlsx nanti --}}
                    <a href="{{ asset('templates/template_guru.xlsx') }}" class="btn btn-outline-secondary btn-sm" download>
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
    $('.custom-file-input').on('change', function() {
        let fileName = $(this).val().split('\\').pop();
        $(this).next('.custom-file-label').addClass("selected").html(fileName);
    });
</script>
@endpush
@endsection