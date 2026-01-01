@extends('layouts.app')
@section('title', 'Edit Izin Guru')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card card-primary">
            <div class="card-header"><h3 class="card-title">Edit Data Izin Guru</h3></div>
            
            <form action="{{ route('admin.teacher-permissions.update', $permission->id) }}" method="POST">
                @csrf @method('PUT')
                
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Nama Guru</label>
                                <input type="text" class="form-control" value="{{ $permission->user->name }}" readonly>
                            </div>
                        </div>
                        <div class="col-md-6">
                             <div class="form-group">
                                <label>Tanggal Izin</label>
                                <input type="date" name="date" class="form-control" value="{{ $permission->date }}" required>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Alasan</label>
                                <select name="reason" class="form-control">
                                    <option value="S" {{ $permission->reason == 'S' ? 'selected' : '' }}>Sakit</option>
                                    <option value="I" {{ $permission->reason == 'I' ? 'selected' : '' }}>Izin Pribadi</option>
                                    <option value="D" {{ $permission->reason == 'D' ? 'selected' : '' }}>Dinas Luar</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                             <div class="form-group">
                                <label>Status Approval</label>
                                <select name="status" class="form-control">
                                    <option value="pending" {{ $permission->status == 'pending' ? 'selected' : '' }}>Pending</option>
                                    <option value="approved" {{ $permission->status == 'approved' ? 'selected' : '' }}>Disetujui</option>
                                    <option value="rejected" {{ $permission->status == 'rejected' ? 'selected' : '' }}>Ditolak</option>
                                </select>
                                <small class="text-muted">Jika disetujui, data otomatis masuk ke Log Absensi.</small>
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label>Keterangan</label>
                        <textarea name="description" class="form-control" rows="2">{{ $permission->description }}</textarea>
                    </div>

                    <div class="form-group">
                        <label>Pesan untuk Guru Piket (Tugas)</label>
                        <textarea name="note_for_substitute" class="form-control" rows="3">{{ $permission->note_for_substitute }}</textarea>
                    </div>
                </div>

                <div class="card-footer">
                    <button type="submit" class="btn btn-primary">Update Data</button>
                    <a href="{{ route('admin.teacher-permissions.index') }}" class="btn btn-default">Batal</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection