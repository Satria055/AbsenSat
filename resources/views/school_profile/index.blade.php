@extends('layouts.app')

@section('title', 'Identitas Sekolah')

@section('content')
{{-- Load Leaflet CSS via CDN (Ringan & Stabil untuk Maps) --}}
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />

<form action="{{ route('admin.school-profile.update') }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')

    <div class="row">
        
        {{-- KOLOM KIRI: Identitas & Maps --}}
        <div class="col-md-8">
            
            {{-- 1. IDENTITAS SEKOLAH --}}
            <div class="card card-primary card-outline shadow-sm">
                <div class="card-header">
                    <h3 class="card-title font-weight-bold"><i class="fas fa-university mr-2"></i> Profil Sekolah</h3>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                {{-- [FIX] Tambahkan for="schoolName" --}}
                                <label for="schoolName">Nama Sekolah <span class="text-danger">*</span></label>
                                {{-- [FIX] Tambahkan id="schoolName" & autocomplete --}}
                                <input type="text" id="schoolName" name="name" class="form-control @error('name') is-invalid @enderror" 
                                       value="{{ old('name', $school->name) }}" required autocomplete="organization">
                                @error('name') <span class="invalid-feedback">{{ $message }}</span> @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                {{-- [FIX] Tambahkan for="npsn" --}}
                                <label for="npsn">NPSN / Kode Sekolah</label>
                                {{-- [FIX] Tambahkan id="npsn" & autocomplete off --}}
                                <input type="text" id="npsn" name="npsn" class="form-control" placeholder="Opsional" 
                                       value="{{ old('npsn', $school->npsn ?? '') }}" autocomplete="off">
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        {{-- [FIX] Tambahkan for="address" --}}
                        <label for="address">Alamat Lengkap</label>
                        {{-- [FIX] Tambahkan id="address" & autocomplete street-address --}}
                        <textarea id="address" name="address" class="form-control" rows="2" placeholder="Jl. Raya..." autocomplete="street-address">{{ old('address', $school->address) }}</textarea>
                    </div>

                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
                                {{-- [FIX] Tambahkan for="phone" --}}
                                <label for="phone">No. Telepon</label>
                                <div class="input-group">
                                    <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-phone"></i></span></div>
                                    {{-- [FIX] Tambahkan id="phone" & autocomplete tel --}}
                                    <input type="text" id="phone" name="phone" class="form-control" value="{{ old('phone', $school->phone) }}" autocomplete="tel">
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                {{-- [FIX] Tambahkan for="email" --}}
                                <label for="email">Email</label>
                                <div class="input-group">
                                    <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-envelope"></i></span></div>
                                    {{-- [FIX] Tambahkan id="email" & autocomplete email --}}
                                    <input type="email" id="email" name="email" class="form-control" value="{{ old('email', $school->email) }}" autocomplete="email">
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                {{-- [FIX] Tambahkan for="website" --}}
                                <label for="website">Website</label>
                                <div class="input-group">
                                    <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-globe"></i></span></div>
                                    {{-- [FIX] Tambahkan id="website" & autocomplete url --}}
                                    <input type="url" id="website" name="website" class="form-control" value="{{ old('website', $school->website) }}" autocomplete="url">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- 2. KEPALA SEKOLAH --}}
            <div class="card card-info card-outline shadow-sm">
                <div class="card-header">
                    <h3 class="card-title font-weight-bold"><i class="fas fa-user-tie mr-2"></i> Kepala Sekolah</h3>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                {{-- [FIX] Tambahkan for="hmName" --}}
                                <label for="hmName">Nama Lengkap</label>
                                {{-- [FIX] Tambahkan id="hmName" & autocomplete name --}}
                                <input type="text" id="hmName" name="headmaster_name" class="form-control" 
                                       value="{{ old('headmaster_name', $school->headmaster_name) }}" placeholder="Nama beserta gelar" autocomplete="name">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                {{-- [FIX] Tambahkan for="hmNip" --}}
                                <label for="hmNip">NIP / NIY</label>
                                {{-- [FIX] Tambahkan id="hmNip" & autocomplete off --}}
                                <input type="text" id="hmNip" name="headmaster_nip" class="form-control" 
                                       value="{{ old('headmaster_nip', $school->headmaster_nip) }}" autocomplete="off">
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- 3. LOKASI & KOORDINAT --}}
            <div class="card card-danger card-outline shadow-sm">
                <div class="card-header">
                    <h3 class="card-title font-weight-bold"><i class="fas fa-map-marked-alt mr-2"></i> Titik Koordinat Absensi</h3>
                </div>
                <div class="card-body">
                    <div class="callout callout-info shadow-sm mb-3 bg-white">
                        <p class="mb-0 text-dark">
                            <i class="fas fa-info-circle text-info mr-1"></i>
                            Geser <strong>Marker Merah</strong> di peta untuk menentukan titik pusat sekolah. Lingkaran merah adalah batas area absensi yang diizinkan.
                        </p>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-4">
                            <div class="form-group">
                                {{-- [FIX] Tambahkan for="lat" (ID lat sudah ada) --}}
                                <label for="lat">Latitude</label>
                                <input type="text" name="latitude" id="lat" class="form-control bg-light" readonly 
                                       value="{{ old('latitude', $school->latitude) }}" autocomplete="off">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                {{-- [FIX] Tambahkan for="lng" (ID lng sudah ada) --}}
                                <label for="lng">Longitude</label>
                                <input type="text" name="longitude" id="lng" class="form-control bg-light" readonly 
                                       value="{{ old('longitude', $school->longitude) }}" autocomplete="off">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                {{-- [FIX] Tambahkan for="radius" (ID radius sudah ada) --}}
                                <label for="radius">Radius (Meter)</label>
                                <div class="input-group">
                                    <input type="number" name="radius_meter" id="radius" class="form-control font-weight-bold text-danger" 
                                           value="{{ old('radius_meter', $school->radius_meter ?? 50) }}" autocomplete="off">
                                    <div class="input-group-append"><span class="input-group-text">m</span></div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    {{-- MAP CONTAINER --}}
                    <div id="map" style="height: 400px; width: 100%; border-radius: 8px; border: 2px solid #ddd;"></div>
                    
                    <button type="button" class="btn btn-outline-primary btn-sm mt-3" onclick="getCurrentLocation()">
                        <i class="fas fa-crosshairs mr-1"></i> Gunakan Lokasi Saya Saat Ini
                    </button>
                </div>
            </div>

            {{-- TOMBOL SIMPAN --}}
            <div class="card shadow-sm">
                <div class="card-body p-3">
                    <button type="submit" class="btn btn-success btn-lg btn-block font-weight-bold shadow-sm">
                        <i class="fas fa-save mr-2"></i> SIMPAN PERUBAHAN
                    </button>
                </div>
            </div>

        </div>

        {{-- KOLOM KANAN: Logo & Info --}}
        <div class="col-md-4">
            
            <div class="card card-primary card-outline shadow-sm">
                <div class="card-header">
                    <h3 class="card-title font-weight-bold">Logo Instansi</h3>
                </div>
                <div class="card-body text-center bg-light">
                    <div class="mt-2 mb-4">
                        @if($school->logo)
                            <img id="logoPreview" src="{{ asset('storage/' . $school->logo) }}" 
                                 class="img-fluid img-circle shadow-sm border" style="width: 150px; height: 150px; object-fit: cover;">
                        @else
                            <img id="logoPreview" src="https://ui-avatars.com/api/?name={{ urlencode($school->name) }}&background=random" 
                                 class="img-fluid img-circle shadow-sm border" style="width: 150px; height: 150px;">
                        @endif
                    </div>
                    
                    <div class="custom-file text-left">
                        {{-- ID logoInput sudah ada --}}
                        <input type="file" name="logo" class="custom-file-input" id="logoInput" accept="image/*">
                        {{-- [FIX] Tambahkan for="logoInput" agar label nyambung --}}
                        <label class="custom-file-label" for="logoInput">Pilih File...</label>
                    </div>
                    <small class="text-muted mt-2 d-block">Format: PNG, JPG (Transparan lebih baik). Max 2MB.</small>
                </div>
            </div>

            <div class="callout callout-info bg-white shadow-sm mt-3">
                <h5 class="text-info font-weight-bold"><i class="fas fa-info-circle mr-1"></i> Fungsi Data</h5>
                <p class="small text-secondary mb-2">Data ini digunakan secara otomatis pada:</p>
                <ul class="pl-3 small text-secondary">
                    <li>Kop Surat Laporan (PDF)</li>
                    <li>Kartu Pelajar & Guru</li>
                    <li>Halaman Login Aplikasi</li>
                    <li>Validasi Jarak Absensi (Radius)</li>
                </ul>
            </div>

        </div>
    </div>
</form>
@endsection

@push('scripts')
{{-- Script Leaflet --}}
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
    // --- 1. LOGO PREVIEW ---
    document.getElementById('logoInput').addEventListener('change', function(e) {
        let fileName = $(this).val().split('\\').pop();
        $(this).next('.custom-file-label').addClass("selected").html(fileName);

        if (e.target.files && e.target.files[0]) {
            var reader = new FileReader();
            reader.onload = function(e) { document.getElementById('logoPreview').src = e.target.result; }
            reader.readAsDataURL(e.target.files[0]);
        }
    });

    // --- 2. LEAFLET MAP LOGIC ---
    var curLat = "{{ $school->latitude && $school->latitude != '' ? $school->latitude : '-6.175392' }}";
    var curLng = "{{ $school->longitude && $school->longitude != '' ? $school->longitude : '106.827153' }}";
    var radius = parseInt("{{ $school->radius_meter ?? 50 }}");

    var map = L.map('map').setView([curLat, curLng], 17);

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; OpenStreetMap contributors'
    }).addTo(map);

    var marker = L.marker([curLat, curLng], {draggable: true}).addTo(map);
    
    var circle = L.circle([curLat, curLng], {
        color: '#dc3545',
        fillColor: '#dc3545',
        fillOpacity: 0.1,
        radius: radius
    }).addTo(map);

    marker.on('dragend', function(e) {
        var pos = marker.getLatLng();
        updatePosition(pos.lat, pos.lng);
    });

    map.on('click', function(e) {
        updatePosition(e.latlng.lat, e.latlng.lng);
    });

    document.getElementById('radius').addEventListener('input', function(e) {
        var r = parseInt(e.target.value) || 0;
        circle.setRadius(r);
    });

    function updatePosition(lat, lng) {
        document.getElementById('lat').value = lat.toFixed(7);
        document.getElementById('lng').value = lng.toFixed(7);
        marker.setLatLng([lat, lng]);
        circle.setLatLng([lat, lng]);
        map.panTo([lat, lng]);
    }

    function getCurrentLocation() {
        if (navigator.geolocation) {
            Swal.fire({
                title: 'Sedang mencari lokasi...',
                didOpen: () => { Swal.showLoading() }
            });

            navigator.geolocation.getCurrentPosition(function(position) {
                var lat = position.coords.latitude;
                var lng = position.coords.longitude;
                updatePosition(lat, lng);
                map.setZoom(19);
                Swal.close();
                Swal.fire({icon: 'success', title: 'Lokasi ditemukan!', timer: 1500, showConfirmButton: false});
            }, function(error) {
                Swal.fire({icon: 'error', title: 'Gagal', text: 'Pastikan GPS aktif dan browser diizinkan.'});
            });
        } else {
            Swal.fire({icon: 'error', title: 'Error', text: 'Browser tidak mendukung Geolocation.'});
        }
    }
</script>
@endpush