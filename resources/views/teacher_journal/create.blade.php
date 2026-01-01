@extends('layouts.app')

@section('title', 'Isi Jurnal Mengajar')

@section('content')
<form action="{{ route('teacher-journal.store', $schedule->id) }}" method="POST" enctype="multipart/form-data">
    @csrf
    
    <div class="row">
        <div class="col-md-4">
            
            <div class="card card-primary card-outline">
                <div class="card-body box-profile">
                    <h3 class="profile-username text-center">{{ $schedule->subject->name }}</h3>
                    <p class="text-muted text-center">
                        {{ $schedule->classroom->level }} {{ $schedule->classroom->name }}
                    </p>
                    <ul class="list-group list-group-unbordered mb-3">
                        <li class="list-group-item">
                            <b>Jam Ke</b> <a class="float-right">{{ $schedule->studyPeriod->name }}</a>
                        </li>
                        <li class="list-group-item">
                            <b>Waktu</b> <a class="float-right">
                                {{ \Carbon\Carbon::parse($schedule->studyPeriod->start_time)->format('H:i') }} - 
                                {{ \Carbon\Carbon::parse($schedule->studyPeriod->end_time)->format('H:i') }}
                            </a>
                        </li>
                    </ul>
                </div>
            </div>

            <div class="card card-primary">
                <div class="card-header">
                    <h3 class="card-title">Materi & Bukti</h3>
                </div>
                <div class="card-body">
                    <div class="form-group">
                        <label>Topik / Bahasan Materi <span class="text-danger">*</span></label>
                        <textarea name="topic" class="form-control" rows="3" placeholder="Contoh: Bab 3 - Aljabar Linear" required></textarea>
                    </div>
                    
                    <div class="form-group">
                        <label>Catatan Tambahan (Opsional)</label>
                        <textarea name="notes" class="form-control" rows="2"></textarea>
                    </div>

                    <div class="form-group">
                        <label>Foto Kegiatan (Opsional)</label>
                        <div class="custom-file">
                            <input type="file" name="photo" class="custom-file-input" id="customFile" accept="image/*">
                            <label class="custom-file-label" for="customFile">Ambil Foto...</label>
                        </div>
                    </div>
                    <div class="form-group">
                        <label>Modul Ajar / RPP (PDF/Doc)</label>
                        <div class="custom-file">
                            <input type="file" name="teaching_module" class="custom-file-input" id="moduleFile" accept=".pdf,.doc,.docx">
                            <label class="custom-file-label" for="moduleFile">Upload Dokumen...</label>
                        </div>
                        <small class="text-muted">Opsional. Maksimal 5MB.</small>
                    </div>
                </div>
            </div>

        </div>

        <div class="col-md-8">
            <div class="card card-success">
                <div class="card-header">
                    <h3 class="card-title">Absensi Siswa</h3>
                    <div class="card-tools">
                        <button type="button" class="btn btn-tool" onclick="markAllPresent()">
                            <i class="fas fa-check-double"></i> Semua Hadir
                        </button>
                    </div>
                </div>
                <div class="card-body p-0 table-responsive" style="max-height: 600px;">
                    <table class="table table-striped table-head-fixed">
                        <thead>
                            <tr>
                                <th width="10">No</th>
                                <th>Nama Siswa</th>
                                <th class="text-center" width="350">Status & Bukti</th> </tr>
                        </thead>
                        <tbody>
                            @foreach($students as $student)
                                @php
                                    // Cek status dari gerbang
                                    // Mapping status teks (Sakit/Izin) ke kode (S/I)
                                    $gateStatus = $gateStatuses[$student->id] ?? null;
                                    
                                    $defaultCheck = 'H'; // Default Hadir
                                    $badge = '';

                                    if ($gateStatus) {
                                        if (stripos($gateStatus, 'Sakit') !== false) {
                                            $defaultCheck = 'S';
                                            $badge = '<span class="badge badge-warning ml-2">Sakit (Gerbang)</span>';
                                        } elseif (stripos($gateStatus, 'Izin') !== false) {
                                            $defaultCheck = 'I';
                                            $badge = '<span class="badge badge-info ml-2">Izin (Gerbang)</span>';
                                        } elseif (stripos($gateStatus, 'Alpha') !== false) {
                                            $defaultCheck = 'A';
                                            $badge = '<span class="badge badge-danger ml-2">Alpha (Gerbang)</span>';
                                        }
                                    }
                                @endphp

                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>
                                        {{ $student->name }} {!! $badge !!} <br>
                                        <small class="text-muted">{{ $student->nis }}</small>
                                    </td>
                                    <td class="text-center align-middle">
                                        <div class="btn-group btn-group-toggle" data-toggle="buttons">
                                            <label class="btn btn-outline-success btn-sm {{ $defaultCheck == 'H' ? 'active' : '' }}">
                                                <input type="radio" name="attendance[{{ $student->id }}]" value="H" {{ $defaultCheck == 'H' ? 'checked' : '' }}> H
                                            </label>
                                            
                                            <label class="btn btn-outline-info btn-sm {{ $defaultCheck == 'S' ? 'active' : '' }}">
                                                <input type="radio" name="attendance[{{ $student->id }}]" value="S" {{ $defaultCheck == 'S' ? 'checked' : '' }}> S
                                            </label>
                                            
                                            <label class="btn btn-outline-warning btn-sm {{ $defaultCheck == 'I' ? 'active' : '' }}">
                                                <input type="radio" name="attendance[{{ $student->id }}]" value="I" {{ $defaultCheck == 'I' ? 'checked' : '' }}> I
                                            </label>
                                            
                                            <label class="btn btn-outline-danger btn-sm {{ $defaultCheck == 'A' ? 'active' : '' }}">
                                                <input type="radio" name="attendance[{{ $student->id }}]" value="A" {{ $defaultCheck == 'A' ? 'checked' : '' }}> A
                                            </label>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="card-footer">
                    <button type="submit" class="btn btn-success btn-lg float-right">
                        <i class="fas fa-save"></i> SIMPAN JURNAL
                    </button>
                </div>
            </div>
        </div>
    </div>
</form>
@endsection

@push('scripts')
<script>
    // Script agar nama file muncul saat upload
    $(function () {
        $('.custom-file-input').on('change', function() {
            let fileName = $(this).val().split('\\').pop();
            $(this).next('.custom-file-label').addClass("selected").html(fileName);
        });
    });

    // Helper: Set Semua Hadir
    function markAllPresent() {
        // Cari semua radio button dengan value 'H' dan klik
        $('input[value="H"]').parent().click();
    }
    function toggleFile(radio, studentId) {
        const box = document.getElementById('evidence-box-' + studentId);
        // Jika Sakit (S) atau Izin (I), tampilkan input file
        if (radio.value === 'S' || radio.value === 'I') {
            $(box).slideDown();
        } else {
            $(box).slideUp();
        }
    }
</script>
@endpush