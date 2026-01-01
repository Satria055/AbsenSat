@extends('layouts.app')
@section('title', 'Ajukan Izin')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card card-warning">
            <div class="card-header">
                <h3 class="card-title">Formulir Izin / Sakit Guru</h3>
            </div>
            
            <form action="{{ route('teacher-permissions.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="card-body">
                    
                    <div class="alert alert-info">
                        <i class="fas fa-info-circle"></i> Pengajuan izin Anda akan diverifikasi oleh Kepala Sekolah atau Kurikulum.
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Tanggal <span class="text-danger">*</span></label>
                                <input type="date" name="date" class="form-control" value="{{ date('Y-m-d') }}" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Jenis Izin <span class="text-danger">*</span></label>
                                <select name="reason" class="form-control" required>
                                    <option value="">-- Pilih Alasan --</option>
                                    <option value="S">Sakit</option>
                                    <option value="I">Izin Pribadi / Keluarga</option>
                                    <option value="D">Dinas Luar Sekolah</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label>Keterangan / Detail <span class="text-danger">*</span></label>
                        <textarea name="description" class="form-control" rows="2" placeholder="Contoh: Demam tinggi / Acara keluarga..." required></textarea>
                    </div>

                    <div class="form-group">
                        <label class="text-primary"><i class="fas fa-chalkboard-teacher"></i> Pesan / Tugas untuk Guru Piket (Opsional)</label>
                        <textarea name="note_for_substitute" class="form-control" rows="3" placeholder="Contoh: Tolong minta siswa mengerjakan LKS halaman 45-50..."></textarea>
                        <small class="text-muted">Isi ini agar kelas tetap kondusif saat Anda tidak ada.</small>
                    </div>

                    <div class="form-group">
                        <label>Lampiran Bukti (Surat Dokter / Surat Tugas)</label>
                        <div class="custom-file">
                            <input type="file" name="evidence" class="custom-file-input" id="evFile" accept="image/*,.pdf">
                            <label class="custom-file-label" for="evFile">Pilih file...</label>
                        </div>
                        <small class="text-muted">Format: JPG, PNG, PDF. Maksimal 2MB.</small>
                    </div>

                </div>
                <div class="card-footer d-flex justify-content-between">
                    <a href="{{ route('teacher-permissions.my_index') }}" class="btn btn-default">Batal</a>
                    <button type="submit" class="btn btn-warning px-4">Kirim Pengajuan</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    $('.custom-file-input').on('change', function() {
        let fileName = $(this).val().split('\\').pop();
        $(this).next('.custom-file-label').addClass("selected").html(fileName);
    });
</script>
@endpush