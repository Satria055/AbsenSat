@extends('layouts.app')
@section('title', 'Data Mata Pelajaran')

@section('content')
<div class="card">
    <div class="card-header">
        <h3 class="card-title">Daftar Mata Pelajaran</h3>
        <div class="card-tools">
            <a href="{{ route('admin.subjects.create') }}" class="btn btn-primary btn-sm"><i class="fas fa-plus"></i> Tambah Mapel</a>
        </div>
    </div>
    <div class="card-body">
        <table class="table table-bordered table-striped datatable">
            <thead>
                <tr>
                    <th class="text-center" style="width: 10px">No</th>
                    <th class="text-center" style="width: 250px">Kode</th>
                    <th class="text-center" style="width: 250px">Nama Mata Pelajaran</th>
                    <th class="text-center">Deskripsi</th>
                    <th class="text-center" style="width: 250px">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($subjects as $subject)
                <tr>
                    <td class="text-center">{{ $loop->iteration }}</td>
                    <td class="text-center"><span class="badge badge-info">{{ $subject->code }}</span></td>
                    <td class="font-weight-bold text-center">{{ $subject->name }}</td>
                    <td class="text-center">{{ $subject->description ?? '-' }}</td>
                    <td class="text-center text-nowrap">
                        <a href="{{ route('admin.subjects.edit', $subject->id) }}" class="btn btn-warning btn-xs"><i class="fas fa-edit"></i></a>
                        <form action="{{ route('admin.subjects.destroy', $subject->id) }}" method="POST" class="d-inline delete-form">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-xs"><i class="fas fa-trash"></i></button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection