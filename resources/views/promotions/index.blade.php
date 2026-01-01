@extends('layouts.app')
@section('title', 'Kenaikan Kelas Massal')

@section('content')
<div class="row">
    
    {{-- KOLOM KIRI: KONTROL --}}
    <div class="col-md-4">
        <div class="card card-primary card-outline shadow-sm sticky-top" style="top: 20px;">
            <div class="card-header">
                <h3 class="card-title font-weight-bold"><i class="fas fa-exchange-alt mr-2"></i> Atur Perpindahan</h3>
            </div>
            <div class="card-body">
                <form method="GET" action="{{ route('admin.promotions.index') }}">
                    <div class="form-group">
                        <label>1. Pilih Kelas Asal</label>
                        <select name="source_class_id" class="form-control select2" onchange="this.form.submit()">
                            <option value="">-- Pilih Kelas --</option>
                            @foreach($classrooms as $c)
                                <option value="{{ $c->id }}" {{ request('source_class_id') == $c->id ? 'selected' : '' }}>
                                    {{ $c->level }} {{ $c->name }}
                                </option>
                            @endforeach
                        </select>
                        <small class="text-muted">Pilih kelas yang akan dinaikkan.</small>
                    </div>
                </form>

                @if(request('source_class_id') && $students->isNotEmpty())
                <hr>
                <form method="POST" action="{{ route('admin.promotions.process') }}" id="promotionForm">
                    @csrf
                    
                    {{-- Input Hidden ID Siswa akan dimasukkan via JS atau Form ini membungkus tabel --}}
                    {{-- KITA PAKAI TEKNIK FORM TERPISAH AGAR RAPI, NANTI JS YANG HANDLE SUBMIT --}}
                    
                    <div class="form-group">
                        <label>2. Jenis Tindakan</label>
                        <div class="custom-control custom-radio mb-2">
                            <input class="custom-control-input" type="radio" id="act_promote" name="action_type" value="promote" checked>
                            <label for="act_promote" class="custom-control-label text-success font-weight-bold">Naik Kelas (Pindah)</label>
                        </div>
                        <div class="custom-control custom-radio">
                            <input class="custom-control-input" type="radio" id="act_graduate" name="action_type" value="graduate">
                            <label for="act_graduate" class="custom-control-label text-danger font-weight-bold">Luluskan (Alumni)</label>
                        </div>
                    </div>

                    <div class="form-group" id="targetBox">
                        <label>3. Pilih Kelas Tujuan</label>
                        <select name="target_class_id" class="form-control select2" required>
                            <option value="">-- Pilih Kelas Baru --</option>
                            @foreach($classrooms as $c)
                                {{-- Cegah memilih kelas yang sama --}}
                                @if($c->id != request('source_class_id'))
                                    <option value="{{ $c->id }}">
                                        {{ $c->level }} {{ $c->name }}
                                    </option>
                                @endif
                            @endforeach
                        </select>
                    </div>

                    <div class="alert alert-warning text-sm mt-3">
                        <i class="fas fa-exclamation-triangle mr-1"></i> 
                        Pastikan Anda telah mencentang siswa di tabel sebelah kanan sebelum memproses.
                    </div>

                    <button type="button" onclick="submitPromotion()" class="btn btn-primary btn-block font-weight-bold shadow-sm">
                        <i class="fas fa-check-circle mr-1"></i> PROSES PINDAH
                    </button>
                </form>
                @endif
            </div>
        </div>
    </div>

    {{-- KOLOM KANAN: DAFTAR SISWA --}}
    <div class="col-md-8">
        <div class="card card-outline card-info shadow-sm">
            <div class="card-header border-0">
                <h3 class="card-title font-weight-bold">
                    @if($sourceClass)
                        Daftar Siswa: <span class="badge badge-warning ml-2">{{ $sourceClass->level }} {{ $sourceClass->name }}</span>
                    @else
                        Silakan Pilih Kelas Asal Dahulu
                    @endif
                </h3>
                
                @if($students->isNotEmpty())
                <div class="card-tools">
                    <button type="button" class="btn btn-tool btn-sm" onclick="checkAll(true)">
                        <i class="fas fa-check-square mr-1"></i> Pilih Semua
                    </button>
                    <button type="button" class="btn btn-tool btn-sm" onclick="checkAll(false)">
                        <i class="far fa-square mr-1"></i> Batal Pilih
                    </button>
                </div>
                @endif
            </div>
            
            <div class="card-body table-responsive p-0" style="height: 500px;">
                <table class="table table-hover table-head-fixed text-nowrap">
                    <thead>
                        <tr>
                            <th width="10%">Pilih</th>
                            <th width="10%">Foto</th>
                            <th>Nama Siswa</th>
                            <th>NIS</th>
                            <th class="text-center">L/P</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($students as $student)
                        <tr>
                            <td class="text-center align-middle">
                                <div class="custom-control custom-checkbox">
                                    {{-- FORM INPUT UNTUK FORM SEBELAH KIRI --}}
                                    {{-- Kita gunakan atribut 'form="promotionForm"' agar input ini dianggap bagian dari form di kolom kiri --}}
                                    <input class="custom-control-input student-check" type="checkbox" 
                                           id="check_{{ $student->id }}" 
                                           name="student_ids[]" 
                                           value="{{ $student->id }}" 
                                           form="promotionForm" checked>
                                    <label for="check_{{ $student->id }}" class="custom-control-label"></label>
                                </div>
                            </td>
                            <td class="align-middle">
                                <img src="{{ $student->avatar ? asset('storage/'.$student->avatar) : 'https://ui-avatars.com/api/?name='.urlencode($student->name) }}" 
                                     class="img-circle" style="width: 30px; height: 30px; object-fit: cover;">
                            </td>
                            <td class="align-middle font-weight-bold">{{ $student->name }}</td>
                            <td class="align-middle text-muted">{{ $student->nis }}</td>
                            <td class="text-center align-middle">{{ $student->gender }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center py-5 text-muted">
                                <i class="fas fa-users-slash fa-3x mb-3"></i><br>
                                Tidak ada siswa di kelas ini atau belum dipilih.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="card-footer text-muted small">
                Total Siswa: <b>{{ $students->count() }}</b>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // Logic Toggle Tampilan Form Lulus/Naik
    $('input[name="action_type"]').change(function() {
        if (this.value === 'graduate') {
            $('#targetBox').slideUp();
            $('select[name="target_class_id"]').prop('required', false);
        } else {
            $('#targetBox').slideDown();
            $('select[name="target_class_id"]').prop('required', true);
        }
    });

    // Logic Check All
    function checkAll(checked) {
        $('.student-check').prop('checked', checked);
    }

    // Logic Submit dengan Validasi Checkbox
    function submitPromotion() {
        if ($('.student-check:checked').length === 0) {
            Swal.fire('Peringatan', 'Pilih minimal satu siswa untuk diproses!', 'warning');
            return;
        }

        let action = $('input[name="action_type"]:checked').val();
        let text = action === 'graduate' 
            ? "Siswa yang dipilih akan diluluskan dan statusnya menjadi Non-Aktif."
            : "Siswa yang dipilih akan dipindahkan ke kelas baru.";

        Swal.fire({
            title: 'Apakah Anda Yakin?',
            text: text,
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Ya, Proses!',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                $('#promotionForm').submit();
            }
        });
    }
</script>
@endpush