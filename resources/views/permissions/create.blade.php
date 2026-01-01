@extends('layouts.app')
@section('title', 'Ajukan Izin')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card card-warning">
            <div class="card-header"><h3 class="card-title">Form Izin Tidak Masuk</h3></div>
            <form action="{{ route('permissions.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="card-body">
                    <div class="form-group">
                        <label>Tanggal Izin</label>
                        <input type="date" name="date" class="form-control" value="{{ date('Y-m-d') }}" required>
                    </div>
                    <div class="form-group">
                        <label>Alasan</label>
                        <select name="reason" class="form-control">
                            <option value="S">Sakit</option>
                            <option value="I">Izin (Kepentingan Keluarga)</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Keterangan Detail</label>
                        <textarea name="description" class="form-control" rows="3" placeholder="Jelaskan alasan..."></textarea>
                    </div>
                    <div class="form-group">
                        <label>Foto Bukti (Surat Dokter / Surat Ortu)</label>
                        <div class="custom-file">
                            <input type="file" name="evidence" class="custom-file-input" id="evFile" required>
                            <label class="custom-file-label" for="evFile">Pilih file...</label>
                        </div>
                    </div>
                </div>
                <div class="card-footer">
                    <button type="submit" class="btn btn-warning btn-block">Kirim Permohonan</button>
                    <a href="{{ route('dashboard') }}" class="btn btn-default btn-block">Batal</a>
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