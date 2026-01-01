@extends('layouts.app')

@section('title', 'Monitoring Jurnal Kelas')

@section('content')
<div class="card">
    <div class="card-header">
        <h3 class="card-title">Jurnal Mengajar Harian</h3>
        <div class="card-tools">
            <form method="GET" class="form-inline">
                <input type="date" name="date" class="form-control form-control-sm" value="{{ $date }}" onchange="this.form.submit()">
            </form>
        </div>
    </div>
    <div class="card-body table-responsive p-0">
        <table class="table table-hover">
            <thead>
                <tr>
                    <th>Jam</th>
                    <th>Guru</th>
                    <th>Kelas / Mapel</th>
                    <th>Materi</th>
                    <th>Foto Kegiatan</th>
                </tr>
            </thead>
            <tbody>
                @forelse($journals as $journal)
                <tr>
                    <td>
                        {{ $journal->start_time }} <br>
                        <small class="badge badge-light">{{ $journal->schedule->studyPeriod->name ?? '-' }}</small>
                    </td>
                    <td>{{ $journal->teacher->name }}</td>
                    <td>
                        <b>{{ $journal->classroom->level }} {{ $journal->classroom->name }}</b> <br>
                        <small class="text-muted">{{ $journal->subject->name }}</small>
                    </td>
                    <td>
                        {{ Str::limit($journal->topic, 50) }}
                    </td>
                    <td>
                        @if($journal->photo_path)
                            <a href="{{ asset('storage/' . $journal->photo_path) }}" target="_blank">
                                <img src="{{ asset('storage/' . $journal->photo_path) }}" class="img-thumbnail" style="height: 40px;">
                            </a>
                        @endif
                    </td>
                </tr>
                @empty
                <tr><td colspan="5" class="text-center text-muted">Belum ada jurnal terisi hari ini.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection