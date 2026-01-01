<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Log in | {{ $school->name ?? 'Sistem Sekolah' }}</title>

    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/css/adminlte.min.css">

    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #ffffff;
            height: 100vh;
            overflow: hidden;
        }

        .login-container {
            height: 100vh;
            display: flex;
            flex-wrap: wrap;
        }

        /* --- BAGIAN KIRI (GAMBAR) --- */
        .login-image {
            background-image: url("{{ asset('img/bggedung.png') }}"); /* Ganti dengan Foto Sekolah Nanti */
            background-size: cover;
            background-position: center;
            flex: 1;
            position: relative;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            text-align: center;
        }

        /* Overlay Gelap di atas gambar */
        .login-image::before {
            content: "";
            position: absolute;
            top: 0; left: 0; right: 0; bottom: 0;
            background: linear-gradient(135deg, rgba(102, 126, 234, 0.8) 0%, rgba(118, 75, 162, 0.9) 100%);
            z-index: 1;
        }

        .login-caption {
            position: relative;
            z-index: 2;
            padding: 0 50px;
        }
        
        .login-caption h1 {
            font-weight: 700;
            font-size: 2.5rem;
            margin-bottom: 10px;
            text-shadow: 0 2px 10px rgba(0,0,0,0.3);
        }

        /* --- BAGIAN KANAN (FORM) --- */
        .login-form-container {
            flex: 0 0 500px; /* Lebar tetap untuk form */
            display: flex;
            flex-direction: column;
            justify-content: center;
            padding: 50px;
            background: white;
            box-shadow: -5px 0 20px rgba(0,0,0,0.05);
            z-index: 10;
        }

        .brand-wrapper {
            display: flex;
            align-items: center;
            margin-bottom: 30px;
        }

        .login-title {
            font-size: 1.8rem;
            font-weight: 700;
            color: #333;
            margin-bottom: 5px;
        }

        .login-subtitle {
            color: #6c757d;
            margin-bottom: 30px;
        }

        /* Styling Input Modern */
        .form-control {
            height: 50px;
            border-radius: 10px;
            background-color: #f8f9fa;
            border: 1px solid #e9ecef;
            padding-left: 45px; /* Ruang untuk ikon */
            transition: all 0.3s;
        }

        .form-control:focus {
            background-color: #fff;
            border-color: #764ba2;
            box-shadow: 0 0 0 4px rgba(118, 75, 162, 0.1);
        }

        .input-icon {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: #adb5bd;
            z-index: 5;
        }

        .form-group {
            position: relative;
            margin-bottom: 20px;
        }

        /* Tombol Login Gradient */
        .btn-login {
            height: 50px;
            border-radius: 10px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            color: white;
            font-weight: 600;
            font-size: 1rem;
            letter-spacing: 1px;
            box-shadow: 0 4px 15px rgba(118, 75, 162, 0.3);
            transition: transform 0.2s;
        }

        .btn-login:hover {
            transform: translateY(-2px);
            color: white;
            box-shadow: 0 6px 20px rgba(118, 75, 162, 0.4);
        }

        /* Responsif HP */
        @media (max-width: 768px) {
            .login-image { display: none; } /* Sembunyikan gambar di HP */
            .login-form-container { flex: 1; padding: 30px; }
        }
    </style>
</head>
<body>

<div class="login-container">
    
    <div class="login-image">
        <div class="login-caption">
            <h1>Selamat Datang!</h1>
            <p>Sistem Informasi Manajemen Sekolah & Absensi Digital Terpadu.</p>
            <p class="mt-4 small" style="opacity: 0.8;">&copy; {{ date('Y') }} {{ $school->name ?? 'Sistem Sekolah' }}</p>
        </div>
    </div>

    <div class="login-form-container">
        
        <div class="brand-wrapper">
            @if(isset($school) && $school->logo)
                <img src="{{ asset('storage/' . $school->logo) }}" alt="Logo" style="width: 50px; height: 50px; object-fit: contain; margin-right: 15px;">
            @else
                <i class="fas fa-school fa-2x text-primary mr-3"></i>
            @endif
            <h4 class="m-0 font-weight-bold text-uppercase" style="color: #764ba2;">{{ $school->name ?? 'Sistem Absensi' }}</h4>
        </div>

        <div class="mb-4">
            <h2 class="login-title">Masuk ke Akun</h2>
            <p class="login-subtitle">Silakan masukkan kredensial Anda untuk melanjutkan.</p>
        </div>

        <form action="{{ route('login.post') }}" method="post">
            @csrf
            
            <div class="form-group">
                <i class="fas fa-user input-icon"></i>
                <input type="text" name="username" class="form-control @error('username') is-invalid @enderror" 
                       placeholder="NIP / NIS / Username" value="{{ old('username') }}" required autofocus>
                @error('username')
                    <span class="text-danger small mt-1 d-block">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <i class="fas fa-lock input-icon"></i>
                <input type="password" name="password" class="form-control @error('password') is-invalid @enderror" 
                       placeholder="Kata Sandi" required>
                @error('password')
                    <span class="text-danger small mt-1 d-block">{{ $message }}</span>
                @enderror
            </div>

            <div class="d-flex justify-content-between align-items-center mb-4">
                <div class="custom-control custom-checkbox">
                    <input type="checkbox" class="custom-control-input" id="remember" name="remember">
                    <label class="custom-control-label text-muted" for="remember">Ingat Saya</label>
                </div>
                </div>

            <button type="submit" class="btn btn-login btn-block">
                MASUK SEKARANG <i class="fas fa-arrow-right ml-2"></i>
            </button>

        </form>

        <div class="mt-5 text-center text-muted small">
            <p>Mengalami masalah saat login? <a href="#" class="text-primary">Hubungi Admin</a></p>
        </div>
    </div>

</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.1/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>