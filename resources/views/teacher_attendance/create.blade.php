@extends('layouts.app')
@section('title', 'Absensi Guru')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card">
            <div class="card-body text-center">
                
                <div id="camera-area" class="mb-3" style="position: relative;">
                    <video id="video" width="100%" height="auto" autoplay playsinline style="border-radius: 10px; background: #000;"></video>
                    <canvas id="canvas" style="display: none;"></canvas>
                </div>
                
                <button id="btn-capture" class="btn btn-primary btn-lg btn-block mb-3">
                    <i class="fas fa-camera"></i> Ambil Foto
                </button>

                <div id="preview-area" style="display: none;" class="mb-3">
                    <img id="photo-preview" src="" class="img-fluid rounded border">
                    <button id="btn-retake" class="btn btn-secondary btn-sm mt-2">Ulangi Foto</button>
                </div>

                <h5 class="mt-4">Lokasi Anda</h5>
                <div id="map-user" style="height: 200px; border-radius: 10px;" class="mb-2"></div>
                <p id="location-status" class="text-muted small">Mencari lokasi...</p>

                <form id="form-attendance" action="{{ route('teacher-attendance.store') }}" method="POST">
                    @csrf
                    <input type="hidden" name="latitude" id="inp-lat">
                    <input type="hidden" name="longitude" id="inp-lng">
                    <input type="hidden" name="photo" id="inp-photo">
                    
                    <button type="submit" id="btn-submit" class="btn btn-success btn-lg btn-block" disabled>
                        <i class="fas fa-check-circle"></i> KIRIM ABSENSI
                    </button>
                </form>

            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />

<script>
    // --- 1. KAMERA ---
    const video = document.getElementById('video');
    const canvas = document.getElementById('canvas');
    const btnCapture = document.getElementById('btn-capture');
    const btnRetake = document.getElementById('btn-retake');
    const previewArea = document.getElementById('preview-area');
    const cameraArea = document.getElementById('camera-area');
    const photoPreview = document.getElementById('photo-preview');
    const inpPhoto = document.getElementById('inp-photo');

    // Akses Kamera Depan
    navigator.mediaDevices.getUserMedia({ video: { facingMode: "user" } })
        .then(stream => { video.srcObject = stream; })
        .catch(err => { alert("Gagal akses kamera: " + err); });

    btnCapture.addEventListener('click', () => {
        // Ambil Gambar dari Video ke Canvas
        canvas.width = video.videoWidth;
        canvas.height = video.videoHeight;
        canvas.getContext('2d').drawImage(video, 0, 0);
        
        // Convert ke Base64
        let dataUrl = canvas.toDataURL('image/png');
        photoPreview.src = dataUrl;
        inpPhoto.value = dataUrl; // Masukkan ke Input Hidden

        // Toggle Tampilan
        cameraArea.style.display = 'none';
        btnCapture.style.display = 'none';
        previewArea.style.display = 'block';
        
        checkReady();
    });

    btnRetake.addEventListener('click', (e) => {
        e.preventDefault();
        cameraArea.style.display = 'block';
        btnCapture.style.display = 'block';
        previewArea.style.display = 'none';
        inpPhoto.value = '';
        checkReady();
    });

    // --- 2. LOKASI (LEAFLET) ---
    // Lokasi Sekolah (Target)
    const schoolLat = {{ $school->latitude ?? 0 }};
    const schoolLng = {{ $school->longitude ?? 0 }};
    const radius = {{ $school->radius_meter ?? 50 }};

    const map = L.map('map-user').setView([schoolLat, schoolLng], 15);
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png').addTo(map);

    // Circle Sekolah (Zona Hijau)
    L.circle([schoolLat, schoolLng], { color: 'green', fillOpacity: 0.1, radius: radius }).addTo(map);

    // Marker User
    let userMarker;

    if (navigator.geolocation) {
        navigator.geolocation.watchPosition(showPosition, showError, { enableHighAccuracy: true });
    } else {
        document.getElementById('location-status').innerText = "Geolocation tidak didukung.";
    }

    function showPosition(position) {
        const lat = position.coords.latitude;
        const lng = position.coords.longitude;

        document.getElementById('inp-lat').value = lat;
        document.getElementById('inp-lng').value = lng;
        document.getElementById('location-status').innerText = "Lokasi ditemukan: " + lat + ", " + lng;

        if (userMarker) map.removeLayer(userMarker);
        userMarker = L.marker([lat, lng]).addTo(map).bindPopup("Posisi Anda").openPopup();
        
        map.setView([lat, lng]); // Fokus ke user
        
        checkReady();
    }

    function showError(error) {
        document.getElementById('location-status').innerText = "Gagal deteksi lokasi: " + error.message;
    }

    // --- 3. VALIDASI ---
    function checkReady() {
        // Tombol submit aktif jika: Ada Foto DAN Ada Lokasi
        const hasPhoto = inpPhoto.value !== "";
        const hasLoc = document.getElementById('inp-lat').value !== "";
        
        document.getElementById('btn-submit').disabled = !(hasPhoto && hasLoc);
    }
</script>
@endpush