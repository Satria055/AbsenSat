import './bootstrap';

import Chart from 'chart.js/auto';
window.Chart = Chart;
// 1. SETUP JQUERY GLOBAL (WAJIB PALING ATAS)
// Kita gunakan 'jQuery' agar tidak bentrok variabel, lalu assign ke window
import jQuery from 'jquery';
window.$ = window.jQuery = jQuery;

// 2. SETUP SELECT2
// Kita import, lalu jalankan factory function-nya agar menempel ke jQuery global
import select2 from 'select2';
select2(); 

// 3. SETUP BOOTSTRAP & ADMINLTE
import 'bootstrap/dist/js/bootstrap.bundle.min.js';
import 'admin-lte/dist/js/adminlte.min.js';

// 4. SETUP DATATABLES
import 'datatables.net-bs4';
import 'datatables.net-responsive-bs4';

// 5. SETUP SWEETALERT
import Swal from 'sweetalert2';
window.Swal = Swal;

// 6. GLOBAL INITIALIZATION
$(document).ready(function() {
    console.log('System Ready.');
    console.log('jQuery Version:', $.fn.jquery);

    // --- DEBUGGING: Cek Status Select2 ---
    if ($.fn.select2) {
        console.log('Select2 Library Loaded Successfully');
        
        // Opsi Global: Inisialisasi otomatis untuk semua class .select2
        // Ini berguna agar Anda tidak perlu menulis ulang di setiap view
        $('.select2').select2({
            theme: 'bootstrap4',
            width: '100%',
            placeholder: "Pilih Data",
            allowClear: true
        });
    } else {
        console.error('Select2 Failed to Load! Check NPM Install.');
    }

    // --- LOGIC DATATABLES ---
    if ($.fn.DataTable) {
        console.log('✅ DataTables Loaded');
        $('.datatable').each(function() {
            $(this).DataTable({
                responsive: true,
                autoWidth: false,
                paging: true,
                searching: true,
                ordering: true,
                info: true,
                lengthChange: true,
                // Bahasa Indonesia Manual (Tanpa AJAX CORS)
                language: {
                    "decimal":        "",
                    "emptyTable":     "Tidak ada data yang tersedia",
                    "info":           "Menampilkan _START_ sampai _END_ dari _TOTAL_ entri",
                    "infoEmpty":      "Menampilkan 0 sampai 0 dari 0 entri",
                    "infoFiltered":   "(disaring dari _MAX_ entri keseluruhan)",
                    "thousands":      ".",
                    "lengthMenu":     "Tampilkan _MENU_ entri",
                    "loadingRecords": "Sedang memuat...",
                    "processing":     "Sedang memproses...",
                    "search":         "Cari:",
                    "zeroRecords":    "Tidak ditemukan data yang sesuai",
                    "paginate": {
                        "first":      "Pertama",
                        "last":       "Terakhir",
                        "next":       "Selanjutnya",
                        "previous":   "Sebelumnya"
                    }
                }
            });
        });
    }

    // --- LOGIC FILE INPUT LABEL ---
    $(document).on('change', '.custom-file-input', function (event) {
        var inputFile = event.currentTarget;
        var fileName = inputFile.files[0].name;
        $(inputFile).parent().find('.custom-file-label').html(fileName);
    });
});