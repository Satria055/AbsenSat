@extends('layouts.app')

@section('title', 'Tahun Ajaran')

@section('content')
<div class="row">
    <div class="col-md-12">
        
        @if(session('success'))
        <div class="alert alert-success alert-dismissible">
            <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
            <h5><i class="icon fas fa-check"></i> Berhasil!</h5>
            {{ session('success') }}
        </div>
        @endif

        @if(session('error'))
        <div class="alert alert-danger alert-dismissible">
            <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
            <h5><i class="icon fas fa-ban"></i> Gagal!</h5>
            {{ session('error') }}
        </div>
        @endif

        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Data Tahun Ajaran</h3>
                <div class="card-tools">
                    <a href="{{ route('admin.academic-years.create') }}" class="btn btn-primary btn-sm">
                        <i class="fas fa-plus"></i> Baru
                    </a>
                </div>
            </div>
            <div class="card-body">
                <table class="table table-bordered table-striped datatable">
                    <thead>
                        <tr>
                            <th class="text-center">Tahun Ajaran</th>
                            <th style="width: 30px" class="text-center">Semester</th>
                            <th class="text-center">Periode</th>
                            <th style="width: 30px" class="text-center">Status</th>
                            <th style="width: 250px" class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($years as $year)
                        <tr class="{{ $year->is_active ? 'table-info' : '' }}">
                            <td class="text-center">{{ $year->name }}</td>
                            <td class="text-center">
                                @if($year->semester == 'odd')
                                    <span class="badge badge-primary">Ganjil</span>
                                @else
                                    <span class="badge badge-info">Genap</span>
                                @endif
                            </td>
                            <td class="text-center">
                                {{ \Carbon\Carbon::parse($year->start_date)->format('d M Y') }} - 
                                {{ \Carbon\Carbon::parse($year->end_date)->format('d M Y') }}
                            </td>
                            <td class="text-center">
                                @if($year->is_active)
                                    <span class="badge badge-success"><i class="fas fa-check"></i> SEDANG AKTIF</span>
                                @else
                                    <form action="{{ route('admin.academic-years.activate', $year->id) }}" method="POST">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="btn btn-outline-secondary btn-xs" onclick="return confirm('Aktifkan tahun ajaran ini? Tahun lain akan otomatis nonaktif.')">
                                            Set Aktif
                                        </button>
                                    </form>
                                @endif
                            </td>
                            <td class="text-center">
                                <a href="{{ route('admin.academic-years.edit', $year->id) }}" class="btn btn-warning btn-xs"><i class="fas fa-edit"></i></a>
                                @if($year->is_active)
                                    <button class="btn btn-danger btn-xs" disabled title="Tahun ajaran aktif tidak bisa dihapus">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                @else
                                    <form action="{{ route('admin.academic-years.destroy', $year->id) }}" method="POST" style="display:inline;">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm shadow-sm" title="Hapus">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                @endif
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