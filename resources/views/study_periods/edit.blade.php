@extends('layouts.app')
@section('title', 'Edit Jam Pembelajaran')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-10">
        <div class="card card-warning card-outline shadow-sm">
            <div class="card-header">
                <h3 class="card-title font-weight-bold">
                    <i class="fas fa-edit mr-2"></i> Edit Jam Pembelajaran
                </h3>
            </div>
            
            <form action="{{ route('admin.study-periods.update', $studyPeriod->id) }}" method="POST">
                @csrf @method('PUT')
                
                <div class="card-body">
                    <div class="row">
                        {{-- KOLOM KIRI --}}
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Nama Sesi <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="fas fa-tag"></i></span>
                                    </div>
                                    <input type="text" name="name" 
                                           class="form-control" 
                                           value="{{ $studyPeriod->name }}" required>
                                </div>
                            </div>

                            <div class="form-group mt-4">
                                <div class="custom-control custom-switch">
                                    <input type="checkbox" class="custom-control-input" id="isBreak" name="is_break" 
                                           {{ $studyPeriod->is_break ? 'checked' : '' }}>
                                    <label class="custom-control-label font-weight-bold" for="isBreak">Tandai sebagai Jam Istirahat</label>
                                </div>
                                <small class="text-muted ml-5 d-block mt-1">
                                    <i class="fas fa-info-circle mr-1"></i> Jika aktif, jam ini tidak bisa dipilih untuk mata pelajaran.
                                </small>
                            </div>
                        </div>

                        {{-- KOLOM KANAN --}}
                        <div class="col-md-6 pl-md-4">
                            <div class="form-group">
                                <label>Waktu Mulai <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="far fa-clock"></i></span>
                                    </div>
                                    <input type="time" name="start_time" class="form-control" 
                                           value="{{ \Carbon\Carbon::parse($studyPeriod->start_time)->format('H:i') }}" required>
                                </div>
                            </div>

                            <div class="form-group">
                                <label>Waktu Selesai <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="fas fa-clock"></i></span>
                                    </div>
                                    <input type="time" name="end_time" class="form-control" 
                                           value="{{ \Carbon\Carbon::parse($studyPeriod->end_time)->format('H:i') }}" required>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card-footer bg-light text-right">
                    <a href="{{ route('admin.study-periods.index') }}" class="btn btn-default mr-2">
                        <i class="fas fa-times mr-1"></i> Batal
                    </a>
                    <button type="submit" class="btn btn-warning px-4 font-weight-bold">
                        <i class="fas fa-save mr-1"></i> Update Data
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection