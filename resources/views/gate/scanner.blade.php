<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Gate Scanner | {{ config('app.name') }}</title>
    
    {{-- CSS Libraries --}}
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/css/adminlte.min.css">
    
    <style>
        /* UI FIX: Background lebih hidup agar tidak sepi */
        body { 
            background-color: #f4f6f9; 
            background-image: radial-gradient(#dee2e6 1px, transparent 1px);
            background-size: 20px 20px;
            overflow-x: hidden; 
            user-select: none; 
            height: 100vh;
        }

        .scanner-container { 
            min-height: 100vh; 
            display: flex; 
            flex-direction: column; 
            justify-content: center; 
            align-items: center; 
            padding: 20px; 
        }
        
        /* Input tersembunyi untuk USB Scanner */
        .scan-input { opacity: 0; position: absolute; z-index: -1; } 
        
        /* Kartu Hasil Scan */
        .result-card { width: 100%; max-width: 450px; display: none; border-radius: 15px; box-shadow: 0 10px 30px rgba(0,0,0,0.15); z-index: 1050; }
        .user-photo { width: 120px; height: 120px; object-fit: cover; border-radius: 50%; border: 4px solid #fff; box-shadow: 0 4px 10px rgba(0,0,0,0.1); margin-top: -60px; background: #fff; }
        .photo-wrapper { height: 60px; margin-bottom: 10px; }

        /* Badge Status */
        .status-badge { font-size: 1.8rem; font-weight: 800; padding: 10px 0; display: block; text-transform: uppercase; letter-spacing: 1px; margin-top: 10px; }
        .bg-hadir { color: #28a745; }
        .bg-telat { color: #dc3545; }
        .bg-pulang { color: #17a2b8; }
        .bg-warning-custom { color: #ffc107; }
        
        /* Jam Digital */
        .clock { font-size: 3.5rem; font-weight: 700; color: #343a40; line-height: 1; margin-bottom: 5px; font-family: 'Courier New', monospace; }
        .date { font-size: 1.2rem; color: #6c757d; margin-bottom: 30px; font-weight: 500; }

        /* Overlay Start */
        #startOverlay {
            position: fixed; top: 0; left: 0; width: 100%; height: 100%;
            background: rgba(33, 37, 41, 0.95); z-index: 9999;
            display: flex; flex-direction: column; justify-content: center; align-items: center;
            color: white; cursor: pointer; backdrop-filter: blur(5px);
        }
        
        /* Animasi Pulse */
        .pulse-icon { animation: pulse 2s infinite; }
        @keyframes pulse {
            0% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(255, 255, 255, 0.7); }
            70% { transform: scale(1); box-shadow: 0 0 0 20px rgba(255, 255, 255, 0); }
            100% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(255, 255, 255, 0); }
        }

        /* Kamera Box */
        #reader { width: 100%; max-width: 400px; border-radius: 15px; overflow: hidden; display: none; margin-bottom: 20px; border: 4px solid #007bff; box-shadow: 0 5px 15px rgba(0,0,0,0.2); }
        
        /* Mode Switcher Buttons */
        .mode-btn { border-radius: 50px !important; padding: 10px 25px; font-weight: bold; margin: 0 5px; transition: all 0.3s; }
        .mode-btn:hover { transform: translateY(-2px); }
    </style>
</head>
<body>

{{-- 1. OVERLAY UNTUK MENGAKTIFKAN AUDIO --}}
<div id="startOverlay">
    <div class="pulse-icon rounded-circle mb-4" style="padding: 20px; background: rgba(255,255,255,0.1);">
        <i class="fas fa-fingerprint fa-4x"></i>
    </div>
    <h2 class="font-weight-bold">KLIK UNTUK MULAI</h2>
    <p class="mb-0 text-white-50">Mengaktifkan Audio & Fullscreen</p>
</div>

{{-- 2. TOMBOL SETTING POJOK KANAN --}}
<div style="position: absolute; top: 15px; right: 15px; z-index: 1000;">
    <button class="btn btn-light shadow-sm btn-sm rounded-pill px-3" id="btnSetting">
        <i class="fas fa-map-marker-alt text-danger mr-1"></i> 
        <span id="gateNameDisplay" class="font-weight-bold">Gerbang Utama</span>
    </button>
</div>

<div class="container-fluid scanner-container">
    
    {{-- 3. AREA JAM & TANGGAL --}}
    <div class="text-center mb-4">
        <div class="clock" id="clock">00:00:00</div>
        <div class="date" id="date">Memuat Tanggal...</div>
        
        <div class="mode-switcher d-inline-flex bg-white p-1 rounded-pill shadow-sm">
            <button class="btn btn-primary mode-btn" id="modeUsb">
                <i class="fas fa-barcode mr-2"></i>Scanner Alat
            </button>
            <button class="btn btn-default mode-btn" id="modeCamera">
                <i class="fas fa-camera mr-2"></i>Kamera HP
            </button>
        </div>
    </div>

    {{-- 4. AREA KAMERA (HIDDEN DEFAULT) --}}
    <div id="reader"></div>
    <div id="cameraStatus" class="alert alert-warning py-1 px-3 text-sm mb-3 rounded-pill" style="display:none;">
        <i class="fas fa-spinner fa-spin mr-1"></i> Menyiapkan kamera...
    </div>

    {{-- 5. INPUT HIDDEN UNTUK SCANNER USB --}}
    <input type="text" id="qrInput" class="scan-input" autocomplete="off" autofocus>

    {{-- 6. KARTU HASIL SCAN --}}
    <div class="card result-card" id="resultCard">
        <div class="card-body text-center pt-0 pb-4">
            <div class="photo-wrapper">
                <img src="" id="userPhoto" class="user-photo">
            </div>
            <h3 id="userName" class="font-weight-bold mb-0 text-truncate text-dark">Nama Siswa</h3>
            <span id="userClass" class="badge badge-light border mt-2 px-3">Kelas -</span>
            
            <div id="statusBadge" class="status-badge">HADIR</div>
            
            <div class="row mt-3 border-top pt-3 mx-1">
                <div class="col-6 border-right">
                    <small class="text-muted d-block">Waktu Scan</small>
                    <strong id="scanTime" class="text-dark h5">--:--</strong>
                </div>
                <div class="col-6">
                    <small class="text-muted d-block">Keterangan</small>
                    <span id="scanMessage" class="font-weight-bold text-success" style="font-size: 0.9rem;">Berhasil</span>
                </div>
            </div>
        </div>
    </div>

    {{-- 7. LOADING SPINNER --}}
    <div id="loading" style="display: none; position: absolute; z-index: 2000;">
        <div class="card p-3 shadow-lg rounded-pill px-4">
            <div class="d-flex align-items-center">
                <div class="spinner-border text-primary spinner-border-sm mr-2" role="status"></div>
                <span class="font-weight-bold text-dark">Memproses Data...</span>
            </div>
        </div>
    </div>

    <div class="mt-auto text-muted text-center small">
        &copy; {{ date('Y') }} {{ isset($school) ? $school->name : config('app.name') }}
        <br>
        <a href="{{ route('dashboard') }}" class="text-muted"><i class="fas fa-arrow-left mr-1"></i> Kembali ke Dashboard</a>
    </div>

</div>

{{-- AUDIO ELEMENTS --}}
<audio id="audioSuccess" src="{{ asset('audio/beep-success.mp3') }}"></audio>
<audio id="audioError" src="{{ asset('audio/beep-error.mp3') }}"></audio>
<audio id="audioLate" src="{{ asset('audio/beep-late.mp3') }}"></audio>

{{-- SCRIPTS --}}
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://unpkg.com/html5-qrcode" type="text/javascript"></script>

<script>
    // --- 1. LOGIC JAM DIGITAL (VANILLA JS - AMAN DARI ERROR JQUERY) ---
    function updateClock() {
        try {
            const now = new Date();
            const timeString = now.toLocaleTimeString('id-ID', { hour12: false, hour: '2-digit', minute: '2-digit', second: '2-digit' }).replace(/\./g, ':');
            const dateString = now.toLocaleDateString('id-ID', { weekday: 'long', day: 'numeric', month: 'long', year: 'numeric' });
            
            const clockEl = document.getElementById('clock');
            const dateEl = document.getElementById('date');
            
            if(clockEl) clockEl.innerText = timeString;
            if(dateEl) dateEl.innerText = dateString;
        } catch (e) { console.error("Clock error", e); }
    }
    // Jalankan segera
    setInterval(updateClock, 1000);
    updateClock();

    // --- 2. LOGIC UTAMA (JQUERY) ---
    $(document).ready(function() {
        let gateName = localStorage.getItem('gate_name') || 'Gerbang Utama';
        $('#gateNameDisplay').text(gateName);
        
        let html5QrcodeScanner = null;
        let isCameraMode = false;
        let isProcessing = false;
        
        // Audio Objects
        const audioSuccess = document.getElementById('audioSuccess');
        const audioError = document.getElementById('audioError');
        const audioLate = document.getElementById('audioLate');

        // --- A. START OVERLAY (FIX AUDIO POLICY) ---
        $('#startOverlay').click(function() {
            $(this).fadeOut(300);
            // Pancing audio agar diizinkan browser
            audioSuccess.play().then(() => { 
                audioSuccess.pause(); 
                audioSuccess.currentTime = 0; 
            }).catch(e => console.log("Audio permission pending"));
            
            if(!isCameraMode) $('#qrInput').focus();
        });

        // --- B. SETTING BUTTON ---
        $('#btnSetting').click(function(e) {
            e.stopPropagation(); // Jangan trigger focus input
            Swal.fire({
                title: 'Lokasi Scanner',
                input: 'text',
                inputValue: gateName,
                text: 'Contoh: Pos Satpam 1, Gerbang Utara',
                showCancelButton: true
            }).then((result) => {
                if (result.isConfirmed && result.value) {
                    gateName = result.value;
                    localStorage.setItem('gate_name', gateName);
                    $('#gateNameDisplay').text(gateName);
                }
            });
        });

        // --- C. MODE SWITCHING ---
        $('#modeUsb').click(function() {
            stopCamera();
            isCameraMode = false;
            $(this).removeClass('btn-default').addClass('btn-primary');
            $('#modeCamera').removeClass('btn-primary').addClass('btn-default');
            $('#reader').slideUp();
            $('#cameraStatus').hide();
            $('#qrInput').focus();
            Swal.fire({ toast: true, position: 'top', icon: 'info', title: 'Mode Scanner Alat Aktif', timer: 1500, showConfirmButton: false });
        });

        $('#modeCamera').click(function() {
            isCameraMode = true;
            $(this).removeClass('btn-default').addClass('btn-primary');
            $('#modeUsb').removeClass('btn-primary').addClass('btn-default');
            $('#reader').slideDown();
            $('#cameraStatus').show();
            startCamera();
        });

        // --- D. CAMERA FUNCTIONS ---
        function startCamera() {
            // Hapus instance lama jika ada
            if(html5QrcodeScanner) { 
                html5QrcodeScanner.clear(); 
            }
            
            html5QrcodeScanner = new Html5Qrcode("reader");
            const config = { fps: 10, qrbox: { width: 250, height: 250 } };
            
            html5QrcodeScanner.start({ facingMode: "environment" }, config, onScanSuccess)
            .then(() => { $('#cameraStatus').hide(); })
            .catch(err => { 
                $('#cameraStatus').removeClass('alert-warning').addClass('alert-danger').html('<i class="fas fa-exclamation-triangle"></i> Gagal akses kamera. Pastikan HTTPS aktif.');
            });
        }

        function stopCamera() {
            if (html5QrcodeScanner) {
                html5QrcodeScanner.stop().then(() => html5QrcodeScanner.clear()).catch(err => {});
            }
        }

        function onScanSuccess(decodedText) {
            if (isProcessing) return;
            processScan(decodedText);
        }

        // --- E. USB INPUT LISTENER ---
        // Jaga fokus tetap di input (Kecuali user sedang klik tombol/alert)
        $(document).on('click', function(e) {
            if (!isCameraMode && !$(e.target).closest('button, a, input, .swal2-container').length) {
                $('#qrInput').focus();
            }
        });

        let typingTimer;
        $('#qrInput').on('input', function() {
            clearTimeout(typingTimer);
            let val = $(this).val().trim();
            // Scanner biasanya ngetik cepat. Kita tunggu dikit baru proses.
            if(val.length > 3) {
                typingTimer = setTimeout(() => {
                    if(!isCameraMode) processScan(val);
                }, 200);
            }
        });

        $('#qrInput').on('keypress', function(e) {
            if (e.which == 13 && !isCameraMode) {
                clearTimeout(typingTimer);
                processScan($(this).val());
            }
        });

        // --- F. CORE PROCESS AJAX ---
        function processScan(token) {
            token = token.trim();
            if (isProcessing || token.length < 3) return;
            
            isProcessing = true;
            if(isCameraMode && html5QrcodeScanner) html5QrcodeScanner.pause();

            // UI Loading
            $('#loading').fadeIn(200);
            $('#resultCard').hide();
            $('#qrInput').val('');

            $.ajax({
                url: "{{ route('admin.gate.process') }}",
                type: "POST",
                data: {
                    _token: "{{ csrf_token() }}",
                    qr_token: token,
                    device_name: gateName
                },
                success: function(response) {
                    showSuccess(response);
                },
                error: function(xhr) {
                    let err = xhr.responseJSON || { message: 'QR Code Tidak Dikenali' };
                    showError(err);
                },
                complete: function() {
                    $('#loading').fadeOut(200);
                    // Delay sejenak sebelum boleh scan lagi
                    setTimeout(() => {
                        $('#resultCard').fadeOut(300);
                        isProcessing = false; 
                        if(isCameraMode && html5QrcodeScanner) html5QrcodeScanner.resume();
                        if(!isCameraMode) {
                        $('#qrInput').val('');
                        $('#qrInput').focus();
                    }
                    }, 2000); 
                }
            });
        }

        function showSuccess(data) {
            let user = data.user;
            
            // Populate Data
            $('#userPhoto').attr('src', user.avatar);
            $('#userName').text(user.name);
            $('#userClass').text(user.kelas);
            $('#scanTime').text(data.check_in || data.check_out || '--:--');
            $('#scanMessage').text(data.message).attr('class', data.status == 'success' ? 'font-weight-bold text-success' : 'font-weight-bold text-warning');

            // Set Warna Status Badge
            let badgeClass = 'text-dark';
            let statusText = 'INFO';
            
            if(data.sound == 'late') { badgeClass = 'bg-telat'; statusText = 'TERLAMBAT'; }
            else if(data.check_out) { badgeClass = 'bg-pulang'; statusText = 'PULANG'; }
            else if(data.status == 'success') { badgeClass = 'bg-hadir'; statusText = 'HADIR'; }
            
            $('#statusBadge').removeClass('bg-hadir bg-telat bg-pulang bg-warning-custom text-dark').addClass(badgeClass).text(statusText);

            $('#resultCard').fadeIn().css('display', 'block');
            
            // Play Sound
            let audio = (data.sound == 'late') ? audioLate : (data.sound == 'warning' ? audioError : audioSuccess);
            if(audio) { audio.currentTime = 0; audio.play().catch(e => {}); }
        }

        function showError(data) {
            audioError.currentTime = 0; 
            audioError.play().catch(e => {});
            
            Swal.fire({
                icon: 'error',
                title: 'Gagal',
                text: data.message,
                timer: 2000,
                showConfirmButton: false,
                backdrop: `rgba(0,0,0,0.4)`
            });
        }
    });
</script>
</body>
</html>