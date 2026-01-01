@extends('layouts.app')
@section('title', 'Tambah Jadwal')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-12">
        <div class="card card-primary card-outline shadow-sm">
            <div class="card-header">
                <h3 class="card-title font-weight-bold">
                    <i class="far fa-calendar-plus mr-2"></i> Form Jadwal Pelajaran Baru
                </h3>
            </div>
            
            <form action="{{ route('admin.schedules.store') }}" method="POST">
                @csrf
                <div class="card-body">
                    <div class="row">
                        
                        {{-- KOLOM KIRI: WAKTU & KELAS --}}
                        <div class="col-md-5 pr-4">
                            <h6 class="text-primary font-weight-bold mb-3"><i class="fas fa-clock mr-1"></i> Waktu & Lokasi</h6>
                            
                            <div class="form-group">
                                <label>Hari <span class="text-danger">*</span></label>
                                <select name="day_of_week" id="day_of_week" class="form-control trigger-check" required>
                                    <option value="">-- Pilih Hari --</option>
                                    @foreach(['Senin','Selasa','Rabu','Kamis','Jumat','Sabtu'] as $day)
                                        <option value="{{ $day }}">{{ $day }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="form-group">
                                <label>Kelas <span class="text-danger">*</span></label>
                                <select name="classroom_id" id="classroom_id" class="form-control trigger-check select2" required>
                                    <option value="">-- Pilih Kelas --</option>
                                    @foreach($classrooms as $c)
                                        <option value="{{ $c->id }}">{{ $c->level }} {{ $c->name }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="form-group mt-4">
                                <label>Pilih Jam Pelajaran <span class="text-danger">*</span></label>
                                <div id="conflict-msg" class="alert alert-danger d-none text-sm">
                                    <i class="fas fa-exclamation-triangle mr-1"></i> Beberapa jam sudah terisi/bentrok.
                                </div>

                                <div class="row" id="study_periods_container">
                                    @foreach($studyPeriods as $sp)
                                    <div class="col-6 mb-2"> 
                                        <input type="radio" id="sp_{{ $sp->id }}" name="study_period_id" value="{{ $sp->id }}" 
                                               class="slot-radio" required>
                                        
                                        <label for="sp_{{ $sp->id }}" class="slot-card w-100 mb-0 shadow-sm {{ $sp->is_break ? 'bg-warning-light' : '' }}">
                                            <div class="d-flex justify-content-between align-items-center">
                                                <span class="font-weight-bold text-sm">{{ $sp->name }}</span>
                                                @if($sp->is_break) <i class="fas fa-mug-hot text-muted"></i> @endif
                                            </div>
                                            <div class="text-xs text-muted mt-1">
                                                {{ \Carbon\Carbon::parse($sp->start_time)->format('H:i') }} - 
                                                {{ \Carbon\Carbon::parse($sp->end_time)->format('H:i') }}
                                            </div>
                                        </label>
                                    </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>

                        {{-- KOLOM KANAN: GURU & MAPEL --}}
                        <div class="col-md-7 pl-4">
                            <h6 class="text-primary font-weight-bold mb-3"><i class="fas fa-chalkboard-teacher mr-1"></i> Pengajar & Materi</h6>

                            <div class="form-group">
                                <label>Guru Pengajar <span class="text-danger">*</span></label>
                                <select name="user_id" id="user_id" class="form-control trigger-check select2" required>
                                    <option value="">-- Pilih Guru --</option>
                                    @foreach($teachers as $t)
                                        <option value="{{ $t->id }}">{{ $t->name }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="form-group">
                                <label>Mata Pelajaran <span class="text-danger">*</span></label>
                                <select name="subject_id" id="subject_id" class="form-control select2" required>
                                    <option value="">-- Pilih Guru Dulu --</option>
                                </select>
                                <small class="text-muted"><i class="fas fa-info-circle text-info"></i> Mapel muncul otomatis sesuai spesialisasi guru.</small>
                            </div>

                            <div class="form-group">
                                <label>Keterangan Tambahan <small class="text-muted">(Opsional)</small></label>
                                <textarea name="description" class="form-control" rows="3" placeholder="Contoh: Di Lab Komputer"></textarea>
                            </div>
                        </div>

                    </div>
                </div>
                
                <div class="card-footer bg-light text-right">
                    <a href="{{ route('admin.schedules.index') }}" class="btn btn-default mr-2">
                        <i class="fas fa-times mr-1"></i> Batal
                    </a>
                    <button type="submit" class="btn btn-primary px-4">
                        <i class="fas fa-save mr-1"></i> Simpan Jadwal
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

{{-- Tambahkan CSS Khusus untuk Slot Radio --}}
@push('styles')
<style>
    /* Radio Button Hidden */
    .slot-radio { position: absolute; opacity: 0; pointer-events: none; }
    
    /* Card Style */
    .slot-card {
        display: block; padding: 8px 12px; border: 1px solid #dee2e6; border-radius: 8px;
        cursor: pointer; transition: all 0.2s; background: #fff;
    }
    
    /* Hover */
    .slot-card:hover { border-color: #007bff; background: #f0f8ff; }
    
    /* Checked State */
    .slot-radio:checked + .slot-card {
        background-color: #007bff; border-color: #007bff; color: white !important;
        box-shadow: 0 4px 6px rgba(0,123,255,0.3) !important;
    }
    .slot-radio:checked + .slot-card .text-muted { color: rgba(255,255,255,0.8) !important; }
    
    /* Disabled State (Conflict) */
    .slot-radio:disabled + .slot-card {
        background-color: #f8d7da; border-color: #f5c6cb; color: #721c24;
        cursor: not-allowed; opacity: 0.7; text-decoration: line-through;
    }
    
    /* Break Time */
    .bg-warning-light { background-color: #fff3cd; border-color: #ffeeba; }
</style>
@endpush

@push('scripts')
<script type="module">
    $(document).ready(function() {
        $('.select2').select2({ theme: 'bootstrap4' });

        // AJAX GURU -> MAPEL
        $('#user_id').change(function() {
            let teacherId = $(this).val();
            let subjectSelect = $('#subject_id');
            
            subjectSelect.empty().append('<option value="">Loading...</option>').trigger('change');

            if (teacherId) {
                $.ajax({
                    url: '/api/teachers/' + teacherId + '/subjects',
                    type: 'GET',
                    dataType: 'json',
                    success: function(data) {
                        subjectSelect.empty().append('<option value="">-- Pilih Mapel --</option>');
                        if (Array.isArray(data) && data.length > 0) {
                            $.each(data, function(key, subject) {
                                subjectSelect.append('<option value="'+ subject.id +'">'+ subject.name +'</option>');
                            });
                        } else {
                            subjectSelect.append('<option value="" disabled>Guru ini belum punya mapel</option>');
                        }
                        subjectSelect.trigger('change');
                    },
                    error: function() { subjectSelect.empty().append('<option value="">Error</option>'); }
                });
            } else {
                subjectSelect.empty().append('<option value="">-- Pilih Guru Dulu --</option>').trigger('change');
            }
            checkConflicts(); 
        });

        $('.trigger-check').change(function() { checkConflicts(); });

        function checkConflicts() {
            let day = $('#day_of_week').val();
            let teacherId = $('#user_id').val();
            let classroomId = $('#classroom_id').val();

            // Reset Visual
            $('.slot-radio').prop('disabled', false);
            $('.slot-card').removeClass('disabled-look'); // Custom class jika perlu
            $('#conflict-msg').addClass('d-none');

            if (day && (teacherId || classroomId)) {
                $.ajax({
                    url: '/api/schedules/check-availability',
                    type: 'POST',
                    data: { _token: '{{ csrf_token() }}', day: day, teacher_id: teacherId, classroom_id: classroomId },
                    success: function(takenSlots) {
                        if (takenSlots.length > 0) {
                            $('#conflict-msg').removeClass('d-none');
                            $.each(takenSlots, function(index, id) {
                                let radio = $('#sp_' + id);
                                radio.prop('disabled', true);
                                radio.prop('checked', false);
                            });
                        }
                    }
                });
            }
        }
    });
</script>
@endpush