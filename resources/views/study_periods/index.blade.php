@extends('layouts.app')
@section('title', 'Jam Pembelajaran')

@section('content')
<div class="row">
    <div class="col-12">
        
        {{-- Flash Message --}}
        @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle mr-1"></i> {{ session('success') }}
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
        @endif

        <div class="card card-outline card-primary shadow-sm">
            <div class="card-header border-0">
                <h3 class="card-title font-weight-bold">
                    <i class="fas fa-clock mr-2 text-primary"></i> Master Jam Pembelajaran
                </h3>
                <div class="card-tools">
                    <a href="{{ route('admin.study-periods.create') }}" class="btn btn-primary btn-sm rounded-pill px-3 shadow-sm">
                        <i class="fas fa-plus mr-1"></i> Tambah Jam
                    </a>
                </div>
            </div>
            <div class="card-body">
                <table class="table table-hover table-striped datatable text-nowrap">
                    <thead class="bg-light">
                        <tr>
                            <th class="text-center" width="5%">No</th>
                            <th>Nama Sesi</th>
                            <th class="text-center">Waktu</th>
                            <th class="text-center">Kategori</th>
                            <th class="text-center" width="15%">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($periods as $period)
                        <tr>
                            <td class="text-center align-middle">{{ $loop->iteration }}</td>
                            <td class="align-middle font-weight-bold text-dark">{{ $period->name }}</td>
                            <td class="text-center align-middle">
                                <span class="badge badge-light border px-2 py-1">
                                    {{ \Carbon\Carbon::parse($period->start_time)->format('H:i') }} - 
                                    {{ \Carbon\Carbon::parse($period->end_time)->format('H:i') }}
                                </span>
                            </td>
                            <td class="text-center align-middle">
                                @if($period->is_break)
                                    <span class="badge badge-warning px-3 py-1 text-white">
                                        <i class="fas fa-mug-hot mr-1"></i> Istirahat
                                    </span>
                                @else
                                    <span class="badge badge-success px-3 py-1">
                                        <i class="fas fa-book-reader mr-1"></i> Pelajaran
                                    </span>
                                @endif
                            </td>
                            <td class="text-center align-middle">
                                <a href="{{ route('admin.study-periods.edit', $period->id) }}" class="btn btn-warning btn-sm shadow-sm mr-1" title="Edit">
                                    <i class="fas fa-edit text-white"></i>
                                </a>
                                <form action="{{ route('admin.study-periods.destroy', $period->id) }}" method="POST" class="d-inline delete-form">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm shadow-sm" title="Hapus">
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
@endsection