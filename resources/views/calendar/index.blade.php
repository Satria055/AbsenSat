@extends('layouts.app')

@section('title', 'Kalender Pendidikan')

@section('content')
<div class="row">
    
    {{-- BAGIAN 1: FORM INPUT (HANYA ADMIN) --}}
    @role('admin')
    <div class="col-md-4 col-lg-3">
        
        {{-- Card Form --}}
        <div class="card card-primary card-outline shadow-sm sticky-top" style="top: 20px;">
            <div class="card-header border-0 pb-0">
                <h4 class="card-title font-weight-bold">
                    <i class="fas fa-plus-circle text-primary mr-2"></i> Tambah Agenda
                </h4>
            </div>
            <div class="card-body">
                <form id="formEvent">
                    
                    <div class="form-group">
                        <label>Judul Kegiatan</label>
                        <div class="input-group">
                            <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-heading"></i></span></div>
                            <input type="text" id="title" class="form-control" placeholder="Contoh: UAS Semester 1" required>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label>Kategori</label>
                        <div class="input-group">
                            <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-tag"></i></span></div>
                            <select id="category" class="form-control">
                                <option value="kegiatan">Kegiatan Sekolah</option>
                                <option value="ujian">Ujian / Penilaian</option>
                                <option value="libur">Hari Libur</option>
                            </select>
                        </div>
                    </div>

                    <div class="form-group">
                        <label>Tanggal Mulai</label>
                        <div class="input-group">
                            <div class="input-group-prepend"><span class="input-group-text"><i class="far fa-calendar-alt"></i></span></div>
                            <input type="date" id="start_date" class="form-control" required>
                        </div>
                    </div>

                    <div class="form-group">
                        <label>Tanggal Selesai <small class="text-muted">(Opsional)</small></label>
                        <div class="input-group">
                            <div class="input-group-prepend"><span class="input-group-text"><i class="far fa-calendar-check"></i></span></div>
                            <input type="date" id="end_date" class="form-control">
                        </div>
                        <small class="text-muted mt-1 d-block">Biarkan kosong jika kegiatan hanya 1 hari.</small>
                    </div>

                    <button type="submit" class="btn btn-primary btn-block shadow-sm font-weight-bold mt-4">
                        <i class="fas fa-save mr-1"></i> Simpan ke Kalender
                    </button>
                </form>
            </div>
        </div>

        {{-- Card Legenda --}}
        <div class="card shadow-sm mt-3 border-0">
            <div class="card-body">
                <h6 class="font-weight-bold mb-3 text-secondary">Keterangan Warna</h6>
                <div class="d-flex flex-column">
                    <span class="badge badge-danger p-2 mb-2 text-left"><i class="fas fa-umbrella-beach mr-2"></i> Hari Libur</span>
                    <span class="badge badge-warning p-2 mb-2 text-left text-white"><i class="fas fa-pen-alt mr-2"></i> Ujian / Penilaian</span>
                    <span class="badge badge-primary p-2 mb-2 text-left"><i class="fas fa-school mr-2"></i> Kegiatan Sekolah</span>
                </div>
                <div class="mt-3 small text-muted border-top pt-2">
                    <i class="fas fa-info-circle mr-1"></i> Klik pada event di kalender untuk menghapus.
                </div>
            </div>
        </div>
    </div>
    @endrole
    
    {{-- BAGIAN 2: KALENDER --}}
    <div class="{{ auth()->user()->hasRole('admin') ? 'col-md-8 col-lg-9' : 'col-md-12' }}">
        <div class="card card-outline card-primary shadow-sm">
            <div class="card-body p-0">
                {{-- Container Kalender --}}
                <div id="calendar" class="p-3"></div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
    /* OVERRIDE FULLCALENDAR CSS AGAR SESUAI TEMA */
    
    /* 1. Header Toolbar */
    .fc-header-toolbar {
        margin-bottom: 1.5rem !important;
        padding: 0.5rem;
    }
    
    /* 2. Judul Bulan */
    .fc-toolbar-title {
        font-size: 1.5rem !important;
        font-weight: 700;
        color: #343a40;
        text-transform: uppercase;
        letter-spacing: 1px;
    }

    /* 3. Tombol (Prev, Next, Today) */
    .fc-button-primary {
        background-color: #fff !important;
        border-color: #dee2e6 !important;
        color: #555 !important;
        box-shadow: 0 2px 4px rgba(0,0,0,0.05);
        border-radius: 50px !important; /* Rounded Buttons */
        padding: 0.4rem 1rem !important;
        font-weight: 600 !important;
        transition: all 0.2s;
    }
    
    .fc-button-primary:hover {
        background-color: #f8f9fa !important;
        transform: translateY(-1px);
        box-shadow: 0 4px 6px rgba(0,0,0,0.1);
    }

    .fc-button-active {
        background-color: #007bff !important; /* Warna Primary Active */
        color: white !important;
        border-color: #007bff !important;
    }

    /* 4. Event Items */
    .fc-event {
        border: none !important;
        border-radius: 4px !important;
        padding: 2px 5px;
        font-size: 0.85rem;
        box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        cursor: pointer;
        transition: transform 0.1s;
    }
    .fc-event:hover {
        transform: scale(1.02);
        opacity: 0.9;
    }

    /* 5. Grid Days */
    .fc-daygrid-day-number {
        font-weight: 600;
        color: #555;
        padding: 8px !important;
    }
    .fc-col-header-cell {
        background-color: #f4f6f9;
        padding: 10px 0 !important;
        color: #666;
        text-transform: uppercase;
        font-size: 0.8rem;
    }
    .fc-day-today {
        background-color: rgba(255, 243, 205, 0.3) !important; /* Highlight hari ini soft yellow */
    }
</style>
@endpush

@push('scripts')
{{-- FullCalendar CDN (Wajib untuk Kalender) --}}
<script src='https://cdn.jsdelivr.net/npm/fullcalendar@6.1.10/index.global.min.js'></script>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const isAdmin = @json(auth()->user()->hasRole('admin'));

        var calendarEl = document.getElementById('calendar');
        var calendar = new FullCalendar.Calendar(calendarEl, {
            initialView: 'dayGridMonth',
            themeSystem: 'standard', // Kita pakai custom CSS di atas
            height: 'auto',
            aspectRatio: 1.8,
            locale: 'id',
            headerToolbar: {
                left: 'prev,next today',
                center: 'title',
                right: 'dayGridMonth,listMonth'
            },
            buttonText: {
                today: 'Hari Ini',
                month: 'Bulan',
                list: 'List Agenda'
            },
            
            // Load Events
            events: "{{ route('calendar.index') }}?type=json",
            
            editable: false,
            droppable: false,
            
            // Event Click (Delete logic)
            eventClick: function(info) {
                if (!isAdmin) return; 

                Swal.fire({
                    title: 'Hapus Kegiatan?',
                    text: info.event.title,
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#d33',
                    cancelButtonColor: '#3085d6',
                    confirmButtonText: 'Ya, Hapus!',
                    cancelButtonText: 'Batal'
                }).then((result) => {
                    if (result.isConfirmed) {
                        $.ajax({
                            url: "{{ url('admin/calendar') }}/" + info.event.id,
                            type: 'DELETE',
                            data: { _token: '{{ csrf_token() }}' },
                            success: function() {
                                info.event.remove();
                                Swal.fire({ icon: 'success', title: 'Terhapus!', toast: true, position: 'top-end', showConfirmButton: false, timer: 3000 });
                            },
                            error: function() {
                                Swal.fire('Gagal', 'Terjadi kesalahan sistem', 'error');
                            }
                        });
                    }
                });
            },

            // Mempercantik Tampilan Event saat dirender
            eventDidMount: function(info) {
                // Tambahkan Tooltip sederhana
                info.el.title = info.event.title;
            }
        });
        
        calendar.render();

        // Form Submit Logic
        if(isAdmin) {
            $('#formEvent').submit(function(e) {
                e.preventDefault();
                
                let btn = $(this).find('button[type="submit"]');
                let originalText = btn.html();
                btn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> Menyimpan...');

                let title = $('#title').val();
                let start = $('#start_date').val();
                let end = $('#end_date').val();
                let cat = $('#category').val();

                $.ajax({
                    url: "{{ route('admin.calendar.store') }}",
                    type: "POST",
                    data: {
                        _token: '{{ csrf_token() }}',
                        title: title,
                        start_date: start,
                        end_date: end,
                        category: cat
                    },
                    success: function(response) {
                        Swal.fire({ icon: 'success', title: 'Berhasil!', text: 'Kegiatan ditambahkan', toast: true, position: 'top-end', showConfirmButton: false, timer: 3000 });
                        calendar.refetchEvents();
                        $('#formEvent')[0].reset();
                    },
                    error: function() {
                        Swal.fire('Gagal', 'Gagal menyimpan data', 'error');
                    },
                    complete: function() {
                        btn.prop('disabled', false).html(originalText);
                    }
                });
            });
        }
    });
</script>
@endpush