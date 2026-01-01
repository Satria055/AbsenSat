@extends('layouts.app')

@section('title', 'Riwayat Izin Saya')

@section('content')
<div class="row">
    <div class="col-12">
        
        @if(session('success'))
        <div class="alert alert-success alert-dismissible">
            <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
            <h5><i class="icon fas fa-check"></i> Berhasil!</h5>
            {{ session('success') }}
        </div>
        @endif

        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Riwayat Pengajuan Izin</h3>
                <div class="card-tools">
                    <a href="{{ route('teacher-permissions.create') }}" class="btn btn-primary btn-sm">
                        <i class="fas fa-plus"></i> Buat Pengajuan Baru
                    </a>
                </div>
            </div>
            <div class="card-body table-responsive p-0">
                <table class="table table-hover text-nowrap table-striped">
                    <thead>
                        <tr>
                            <th>Tanggal</th>
                            <th>Alasan</th>
                            <th>Keterangan</th>
                            <th>Lampiran</th> <th>Tugas (Piket)</th> <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($permissions as $p)
                        <tr>
                            <td>{{ \Carbon\Carbon::parse($p->date)->isoFormat('D MMMM Y') }}</td>
                            <td>
                                @if($p->reason == 'S') <span class="badge badge-warning">Sakit</span>
                                @elseif($p->reason == 'I') <span class="badge badge-info">Izin Pribadi</span>
                                @elseif($p->reason == 'D') <span class="badge badge-primary">Dinas Luar</span>
                                @endif
                            </td>
                            <td>{{ Str::limit($p->description, 30) }}</td>
                            
                            <td>
                                @if($p->evidence_path)
                                    <a href="{{ asset('storage/' . $p->evidence_path) }}" target="_blank" class="btn btn-xs btn-outline-secondary">
                                        <i class="fas fa-paperclip"></i> Lihat File
                                    </a>
                                @else
                                    <span class="text-muted text-xs">-</span>
                                @endif
                            </td>

                            <td>
                                @if($p->note_for_substitute)
                                    <button type="button" class="btn btn-xs btn-default" data-toggle="modal" data-target="#modal-task-{{ $p->id }}">
                                        <i class="fas fa-sticky-note text-warning"></i> Baca Pesan
                                    </button>

                                    <div class="modal fade" id="modal-task-{{ $p->id }}">
                                        <div class="modal-dialog">
                                            <div class="modal-content">
                                                <div class="modal-header bg-light">
                                                    <h5 class="modal-title">Pesan untuk Guru Piket</h5>
                                                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                                                </div>
                                                <div class="modal-body" style="white-space: normal;">
                                                    <p class="text-justify">{{ $p->note_for_substitute }}</p>
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal">Tutup</button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>

                            <td>
                                @if($p->status == 'pending')
                                    <span class="badge badge-secondary">Menunggu Approval</span>
                                @elseif($p->status == 'approved')
                                    <span class="badge badge-success"><i class="fas fa-check"></i> Disetujui</span>
                                @else
                                    <span class="badge badge-danger">Ditolak</span>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted py-4">Belum ada riwayat pengajuan izin.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection