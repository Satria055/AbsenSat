@extends('layouts.app')

@section('title', 'Edit Aturan Jam')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-10">
        <div class="card card-warning card-outline shadow-sm">
            <div class="card-header">
                <h3 class="card-title font-weight-bold">
                    <i class="fas fa-clock mr-2"></i> Edit Aturan Jam: <span class="text-uppercase">{{ $attendanceRule->day_of_week }}</span>
                </h3>
                <div class="card-tools">
                    <span class="badge badge-{{ $attendanceRule->type == 'guru' ? 'primary' : 'info' }} px-3">
                        Tipe: {{ ucfirst($attendanceRule->type) }}
                    </span>
                </div>
            </div>
            
            <form action="{{ route('admin.attendance-rules.update', $attendanceRule->id) }}" method="POST">
                @csrf
                @method('PUT')
                
                <div class="card-body">
                    <div class="row">
                        
                        {{-- KOLOM KIRI: ATURAN MASUK --}}
                        <div class="col-md-6">
                            <h6 class="text-success font-weight-bold mb-4 border-bottom pb-2">
                                <i class="fas fa-sun mr-1"></i> Sesi Pagi (Datang)
                            </h6>

                            <div class="form-group">
                                <label>Mulai Absen Masuk</label>
                                <div class="input-group">
                                    <div class="input-group-prepend"><span class="input-group-text"><i class="far fa-clock"></i></span></div>
                                    <input type="time" name="check_in_start" class="form-control" value="{{ $attendanceRule->check_in_start }}" required>
                                </div>
                                <small class="text-muted">Jam paling awal scanner bisa menerima absen masuk.</small>
                            </div>

                            <div class="form-group">
                                <label>Batas Akhir Absen Masuk</label>
                                <div class="input-group">
                                    <div class="input-group-prepend"><span class="input-group-text"><i class="far fa-clock"></i></span></div>
                                    <input type="time" name="check_in_end" class="form-control" value="{{ $attendanceRule->check_in_end }}" required>
                                </div>
                                <small class="text-muted">Lewat jam ini, scanner menolak absen masuk (dianggap Alpha/Bolos).</small>
                            </div>

                            <div class="form-group mt-4 p-3 bg-light rounded border-left border-danger" style="border-left-width: 5px !important;">
                                <label class="text-danger">Batas Toleransi Terlambat</label>
                                <div class="input-group">
                                    <div class="input-group-prepend"><span class="input-group-text bg-danger text-white"><i class="fas fa-exclamation-triangle"></i></span></div>
                                    <input type="time" name="late_limit" class="form-control is-invalid" value="{{ $attendanceRule->late_limit }}" required>
                                </div>
                                <small class="text-danger font-weight-bold mt-1 d-block">
                                    Lewat jam ini, status otomatis menjadi "TERLAMBAT".
                                </small>
                            </div>
                        </div>

                        {{-- KOLOM KANAN: ATURAN PULANG --}}
                        <div class="col-md-6 pl-md-4">
                            <h6 class="text-info font-weight-bold mb-4 border-bottom pb-2">
                                <i class="fas fa-moon mr-1"></i> Sesi Sore (Pulang)
                            </h6>

                            <div class="form-group">
                                <label>Mulai Absen Pulang</label>
                                <div class="input-group">
                                    <div class="input-group-prepend"><span class="input-group-text"><i class="far fa-clock"></i></span></div>
                                    <input type="time" name="check_out_start" class="form-control" value="{{ $attendanceRule->check_out_start }}" required>
                                </div>
                                <small class="text-muted">Siswa/Guru baru bisa scan pulang mulai jam ini.</small>
                            </div>

                            <div class="form-group">
                                <label>Batas Akhir Scan Pulang</label>
                                <div class="input-group">
                                    <div class="input-group-prepend"><span class="input-group-text"><i class="far fa-clock"></i></span></div>
                                    <input type="time" name="check_out_end" class="form-control" value="{{ $attendanceRule->check_out_end }}" required>
                                </div>
                                <small class="text-muted">Batas waktu mesin scanner aktif untuk kepulangan.</small>
                            </div>
                        </div>

                    </div>
                </div>

                <div class="card-footer bg-light text-right">
                    <a href="{{ route('admin.attendance-rules.index') }}" class="btn btn-default mr-2">
                        <i class="fas fa-times mr-1"></i> Batal
                    </a>
                    <button type="submit" class="btn btn-warning px-4 font-weight-bold">
                        <i class="fas fa-save mr-1"></i> Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection