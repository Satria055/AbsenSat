@extends('layouts.app')
@section('title', 'Edit Jadwal')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-12">
        <div class="card card-warning card-outline shadow-sm">
            <div class="card-header">
                <h3 class="card-title font-weight-bold">
                    <i class="fas fa-edit mr-2"></i> Edit Jadwal Pelajaran
                </h3>
            </div>
            
            <form action="{{ route('admin.schedules.update', $schedule->id) }}" method="POST">
                @csrf @method('PUT')
                
                <div class="card-body">
                    <div class="row">
                        
                        {{-- KOLOM KIRI --}}
                        <div class="col-md-5 pr-4">
                            <h6 class="text-warning font-weight-bold mb-3"><i class="fas fa-clock mr-1"></i> Waktu & Lokasi</h6>
                            
                            <div class="form-group">
                                <label>Hari</label>
                                <select name="day_of_week" id="day_of_week" class="form-control trigger-check" required>
                                    @foreach(['Senin','Selasa','Rabu','Kamis','Jumat','Sabtu'] as $day)
                                        <option value="{{ $day }}" {{ $schedule->day_of_week == $day ? 'selected' : '' }}>{{ $day }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="form-group">
                                <label>Kelas</label>
                                <select name="classroom_id" id="classroom_id" class="form-control trigger-check select2" required>
                                    @foreach($classrooms as $c)
                                        <option value="{{ $c->id }}" {{ $schedule->classroom_id == $c->id ? 'selected' : '' }}>
                                            {{ $c->level }} {{ $c->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="form-group mt-4">
                                <label>Jam Pelajaran</label>
                                <div id="conflict-msg" class="alert alert-danger d-none text-sm">
                                    <i class="fas fa-exclamation-triangle mr-1"></i> Slot waktu bentrok.
                                </div>

                                <div class="row" id="study_periods_container">
                                    @foreach($studyPeriods as $sp)
                                    <div class="col-6 mb-2"> 
                                        <input type="radio" id="sp_{{ $sp->id }}" name="study_period_id" value="{{ $sp->id }}" 
                                               class="slot-radio" required
                                               {{ $schedule->study_period_id == $sp->id ? 'checked' : '' }}>
                                        
                                        <label for="sp_{{ $sp->id }}" class="slot-card w-100 mb-0 shadow-sm {{ $sp->is_break ? 'bg-warning-light' : '' }}">
                                            <div class="d-flex justify-content-between align-items-center">
                                                <span class="font-weight-bold text-sm">{{ $sp->name }}</span>
                                            </div>
                                            <div class="text-xs text-muted mt-1">
                                                {{ \Carbon\Carbon::parse($sp->start_time)->format('H:i') }} - {{ \Carbon\Carbon::parse($sp->end_time)->format('H:i') }}
                                            </div>
                                        </label>
                                    </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>

                        {{-- KOLOM KANAN --}}
                        <div class="col-md-7 pl-4">
                            <h6 class="text-warning font-weight-bold mb-3"><i class="fas fa-chalkboard-teacher mr-1"></i> Pengajar & Materi</h6>

                            <div class="form-group">
                                <label>Guru Pengajar</label>
                                <select name="user_id" id="user_id" class="form-control trigger-check select2" required>
                                    @foreach($teachers as $t)
                                        <option value="{{ $t->id }}" {{ $schedule->user_id == $t->id ? 'selected' : '' }}>{{ $t->name }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="form-group">
                                <label>Mata Pelajaran</label>
                                <select name="subject_id" id="subject_id" class="form-control select2" required>
                                    {{-- Opsi ini akan diisi ulang oleh AJAX, tapi kita set default selected --}}
                                    @foreach($subjects as $sub)
                                        <option value="{{ $sub->id }}" {{ $schedule->subject_id == $sub->id ? 'selected' : '' }}>
                                            {{ $sub->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="form-group">
                                <label>Keterangan</label>
                                <input type="text" name="description" class="form-control" value="{{ $schedule->description }}">
                            </div>
                        </div>

                    </div>
                </div>

                <div class="card-footer bg-light text-right">
                    <a href="{{ route('admin.schedules.index') }}" class="btn btn-default mr-2">
                        <i class="fas fa-times mr-1"></i> Batal
                    </a>
                    <button type="submit" class="btn btn-warning px-4 font-weight-bold">
                        <i class="fas fa-save mr-1"></i> Update Jadwal
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
    /* Gunakan CSS yang sama dengan Create */
    .slot-radio { position: absolute; opacity: 0; pointer-events: none; }
    .slot-card {
        display: block; padding: 8px 12px; border: 1px solid #dee2e6; border-radius: 8px;
        cursor: pointer; transition: all 0.2s; background: #fff;
    }
    .slot-card:hover { border-color: #ffc107; background: #fff3cd; }
    
    .slot-radio:checked + .slot-card {
        background-color: #ffc107; border-color: #ffc107; color: #1f2d3d !important;
        box-shadow: 0 4px 6px rgba(255,193,7,0.3) !important;
    }
    .slot-radio:disabled + .slot-card {
        background-color: #e9ecef; border-color: #dee2e6; color: #6c757d;
        cursor: not-allowed; opacity: 0.6; text-decoration: line-through;
    }
</style>
@endpush

@push('scripts')
<script type="module">
    $(document).ready(function() {
        $('.select2').select2({ theme: 'bootstrap4' });

        // Cek Konflik Awal (Kecualikan ID sendiri)
        checkConflicts();

        $('#user_id').change(function() {
            // ... (Logic AJAX guru->mapel sama dengan create, copy dari sana jika perlu) ...
            // Tapi untuk Edit, kita perlu hati-hati agar tidak me-reset mapel yang sudah ada jika guru tidak berubah.
            // Sederhananya, biarkan user memilih manual jika guru diganti.
            checkConflicts();
        });

        $('.trigger-check').change(function() { checkConflicts(); });

        function checkConflicts() {
            let day = $('#day_of_week').val();
            let teacherId = $('#user_id').val();
            let classroomId = $('#classroom_id').val();
            let currentId = "{{ $schedule->id }}";

            $('.slot-radio').prop('disabled', false);
            $('#conflict-msg').addClass('d-none');

            if (day && (teacherId || classroomId)) {
                $.ajax({
                    url: '/api/schedules/check-availability',
                    type: 'POST',
                    data: { 
                        _token: '{{ csrf_token() }}', day: day, teacher_id: teacherId, 
                        classroom_id: classroomId, ignore_id: currentId 
                    },
                    success: function(takenSlots) {
                        if (takenSlots.length > 0) {
                            $('#conflict-msg').removeClass('d-none');
                            $.each(takenSlots, function(index, id) {
                                let radio = $('#sp_' + id);
                                radio.prop('disabled', true);
                                if (radio.is(':checked')) {
                                    radio.prop('checked', false);
                                    alert("Slot waktu ini sudah terisi. Silakan pilih jam lain.");
                                }
                            });
                        }
                    }
                });
            }
        }
    });
</script>
@endpush