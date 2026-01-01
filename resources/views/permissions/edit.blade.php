@extends('layouts.app')
@section('title', 'Edit Izin Siswa')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card card-warning">
            <div class="card-header"><h3 class="card-title">Edit Data Izin</h3></div>
            <form action="{{ route('admin.permissions.update', $permission->id) }}" method="POST">
                @csrf @method('PUT')
                <div class="card-body">
                    <div class="form-group">
                        <label>Nama Siswa</label>
                        <input type="text" class="form-control" value="{{ $permission->student->name }}" readonly>
                    </div>
                    <div class="form-group">
                        <label>Tanggal</label>
                        <input type="date" name="date" class="form-control" value="{{ $permission->date }}" required>
                    </div>
                    <div class="form-group">
                        <label>Alasan</label>
                        <select name="reason" class="form-control">
                            <option value="S" {{ $permission->reason == 'S' ? 'selected' : '' }}>Sakit</option>
                            <option value="I" {{ $permission->reason == 'I' ? 'selected' : '' }}>Izin</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Status Approval</label>
                        <select name="status" class="form-control">
                            <option value="pending" {{ $permission->status == 'pending' ? 'selected' : '' }}>Pending</option>
                            <option value="approved" {{ $permission->status == 'approved' ? 'selected' : '' }}>Disetujui</option>
                            <option value="rejected" {{ $permission->status == 'rejected' ? 'selected' : '' }}>Ditolak</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Keterangan</label>
                        <textarea name="description" class="form-control">{{ $permission->description }}</textarea>
                    </div>
                </div>
                <div class="card-footer">
                    <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                    <a href="{{ route('admin.permissions.index') }}" class="btn btn-default">Batal</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection