@extends('layouts.app')
@section('title', 'Jadwal Pelajaran')

@section('content')
<div class="row">
    <div class="col-12">
        
        {{-- FILTER CARD --}}
        <div class="card card-outline card-primary {{ request('classroom_id') ? '' : 'collapsed-card' }} shadow-sm mb-4">
            <div class="card-header">
                <h3 class="card-title">
                    <i class="fas fa-filter mr-1"></i> Filter Jadwal
                    @if(request('classroom_id'))
                        <span class="badge badge-warning ml-2">{{ $classrooms->find(request('classroom_id'))->name ?? 'Unknown' }}</span>
                    @endif
                </h3>
                <div class="card-tools">
                    <button type="button" class="btn btn-tool" data-card-widget="collapse">
                        <i class="fas {{ request('classroom_id') ? 'fa-minus' : 'fa-plus' }}"></i>
                    </button>
                </div>
            </div>
            <div class="card-body bg-light">
                <form action="{{ route('admin.schedules.index') }}" method="GET">
                    <div class="row align-items-center">
                        <div class="col-md-10">
                            <div class="d-flex flex-wrap" style="max-height: 150px; overflow-y: auto;">
                                <input type="radio" id="all_class" name="classroom_id" value="" 
                                    class="filter-radio" onchange="this.form.submit()" {{ request('classroom_id') == '' ? 'checked' : '' }}>
                                <label for="all_class" class="filter-card shadow-sm mr-2 mb-2 bg-white">Semua</label>
    
                                @foreach($classrooms as $class)
                                    <input type="radio" id="class_{{ $class->id }}" name="classroom_id" value="{{ $class->id }}" 
                                        class="filter-radio" onchange="this.form.submit()" {{ request('classroom_id') == $class->id ? 'checked' : '' }}>
                                    <label for="class_{{ $class->id }}" class="filter-card shadow-sm mr-2 mb-2 bg-white">{{ $class->name }}</label>
                                @endforeach
                            </div>
                        </div>
                        <div class="col-md-2 text-right">
                            @if(request('classroom_id'))
                                <a href="{{ route('admin.schedules.index') }}" class="btn btn-secondary btn-block shadow-sm"><i class="fas fa-undo mr-1"></i> Reset</a>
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
                    <i class="far fa-calendar-alt mr-2 text-primary"></i> Data Jadwal Pelajaran
                    @if(isset($activeYear))
                        <span class="badge badge-success ml-2 font-weight-normal">{{ $activeYear->name }} ({{ ucfirst($activeYear->semester) }})</span>
                    @else
                        <span class="badge badge-danger ml-2">Tahun Ajaran Nonaktif</span>
                    @endif
                </h3>
                <div class="card-tools">
                    <a href="{{ route('admin.schedules.create') }}" class="btn btn-primary btn-sm rounded-pill px-3 shadow-sm">
                        <i class="fas fa-plus mr-1"></i> Tambah Jadwal
                    </a>
                </div>
            </div>
            <div class="card-body">
                <table class="table table-hover table-striped datatable text-nowrap w-100">
                    <thead class="bg-light">
                        <tr>
                            <th class="text-center" width="5%">Hari</th>
                            <th class="text-center" width="10%">Jam</th>
                            <th class="text-center" width="15%">Waktu</th>
                            <th class="text-center">Kelas</th>
                            <th>Mata Pelajaran</th>
                            <th>Guru Pengajar</th>
                            <th class="text-center" width="10%">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($schedules as $schedule)
                        <tr>
                            <td class="text-center align-middle">
                                @php 
                                    $dayColors = ['Senin'=>'primary', 'Selasa'=>'info', 'Rabu'=>'success', 'Kamis'=>'warning', 'Jumat'=>'danger', 'Sabtu'=>'secondary'];
                                    $color = $dayColors[$schedule->day_of_week] ?? 'secondary';
                                @endphp
                                <span class="badge badge-{{ $color }} px-2">{{ $schedule->day_of_week }}</span>
                            </td>
                            <td class="text-center align-middle font-weight-bold">{{ $schedule->studyPeriod->name ?? '-' }}</td>
                            <td class="text-center align-middle">
                                <span class="badge badge-light border text-muted">
                                    {{ \Carbon\Carbon::parse($schedule->studyPeriod->start_time)->format('H:i') }} - 
                                    {{ \Carbon\Carbon::parse($schedule->studyPeriod->end_time)->format('H:i') }}
                                </span>
                            </td>
                            <td class="text-center align-middle font-weight-bold">{{ $schedule->classroom->name ?? '-' }}</td>
                            <td class="align-middle">{{ $schedule->subject->name ?? '-' }}</td>
                            <td class="align-middle text-muted">{{ $schedule->teacher->name ?? '-' }}</td>
                            <td class="text-center align-middle">
                                <a href="{{ route('admin.schedules.edit', $schedule->id) }}" class="btn btn-warning btn-sm shadow-sm mr-1" title="Edit">
                                    <i class="fas fa-edit text-white"></i>
                                </a>
                                <form action="{{ route('admin.schedules.destroy', $schedule->id) }}" method="POST" class="delete-form d-inline">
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