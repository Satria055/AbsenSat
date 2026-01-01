@extends('layouts.app')
@section('title', 'Data Kelas')

@section('content')
<div class="card">
    <div class="card-header">
        <h3 class="card-title">Daftar Kelas</h3>
        <div class="card-tools">
            <a href="{{ route('admin.classrooms.create') }}" class="btn btn-primary btn-sm"><i class="fas fa-plus"></i> Tambah Kelas</a>
        </div>
    </div>
    <div class="card-body">
        <table class="table table-bordered table-striped datatable">
            <thead>
                <tr>
                    <th style="width: 10px" class="text-center">No</th>
                    <th class="text-center">Tingkat</th>
                    <th class="text-center">Nama Kelas</th>
                    <th class="text-center">Jurusan</th>
                    <th style="width: 250px" class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($classrooms as $key => $row)
                <tr>
                    <td class="text-center">{{ $loop->iteration }}</td>
                    <td class="text-center">{{ $row->level }}</td>
                    <td class="text-center">{{ $row->name }}</td>
                    <td class="text-center">{{ $row->major ?? '-' }}</td>
                    <td class="text-center text-nowrap">
                        <a href="{{ route('admin.classrooms.show', $row->id) }}" class="btn btn-info btn-xs">
                            <i class="fas fa-eye"></i>
                        </a>
                        <a href="{{ route('admin.classrooms.edit', $row->id) }}" class="btn btn-warning btn-xs"><i class="fas fa-edit"></i></a>
                        <form action="{{ route('admin.classrooms.destroy', $row->id) }}" method="POST" class="d-inline delete-form">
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