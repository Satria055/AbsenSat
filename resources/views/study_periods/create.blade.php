@extends('layouts.app')
@section('title', 'Tambah Jam Pembelajaran')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-10">
        <div class="card card-primary card-outline shadow-sm">
            <div class="card-header">
                <h3 class="card-title font-weight-bold">
                    <i class="fas fa-plus-circle mr-2"></i> Form Jam Pembelajaran
                </h3>
            </div>
            
            <form action="{{ route('admin.study-periods.store') }}" method="POST">
                @csrf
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
                                           placeholder="Contoh: Jam Ke-1" required autofocus>
                                </div>
                            </div>

                            <div class="form-group mt-4">
                                <div class="custom-control custom-switch">
                                    <input type="checkbox" class="custom-control-input" id="isBreak" name="is_break">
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
                                    <input type="time" name="start_time" class="form-control" required>
                                </div>
                            </div>

                            <div class="form-group">
                                <label>Waktu Selesai <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="fas fa-clock"></i></span>
                                    </div>
                                    <input type="time" name="end_time" class="form-control" required>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="card-footer bg-light text-right">
                    <a href="{{ route('admin.study-periods.index') }}" class="btn btn-default mr-2">
                        <i class="fas fa-times mr-1"></i> Batal
                    </a>
                    <button type="submit" class="btn btn-primary px-4">
                        <i class="fas fa-save mr-1"></i> Simpan Data
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection