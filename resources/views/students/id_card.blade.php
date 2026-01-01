<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Kartu Pelajar - {{ $student->name }}</title>
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background-color: #e9ecef; -webkit-print-color-adjust: exact; }
        
        .id-card-wrapper {
            width: 320px; /* Ukuran Standar ID Card Vertikal */
            height: 480px;
            background: #fff;
            border-radius: 12px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
            overflow: hidden;
            margin: 40px auto;
            position: relative;
            border: 1px solid #ddd;
        }

        .header-bg {
            background: linear-gradient(135deg, #007bff 0%, #0056b3 100%);
            height: 110px;
            text-align: center;
            color: white;
            padding-top: 20px;
            border-bottom-left-radius: 50% 20px;
            border-bottom-right-radius: 50% 20px;
        }
        .school-name { font-size: 11px; text-transform: uppercase; letter-spacing: 1px; opacity: 0.9; }
        .card-title { font-size: 18px; font-weight: 800; margin-top: 2px; text-transform: uppercase; }

        .photo-wrapper {
            margin-top: -50px;
            text-align: center;
        }
        .photo {
            width: 110px; height: 110px;
            object-fit: cover;
            border-radius: 50%;
            border: 5px solid #fff;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
            background: #f8f9fa;
        }

        .content { text-align: center; padding: 10px 20px; margin-top: 5px; }
        .student-name { font-size: 18px; font-weight: bold; color: #333; line-height: 1.2; margin-bottom: 2px; }
        .student-nis { font-size: 13px; color: #666; font-weight: 600; background: #f0f2f5; padding: 2px 10px; border-radius: 20px; display: inline-block; margin-bottom: 15px; }

        .details { font-size: 12px; text-align: left; margin-bottom: 15px; color: #444; }
        .details table { width: 100%; }
        .details td { padding: 3px 0; border-bottom: 1px dashed #eee; }
        .details td:first-child { font-weight: 600; color: #666; width: 35%; }

        .qr-section { text-align: center; padding-top: 10px; }
        .qr-img { width: 70px; height: 70px; }
        .qr-label { font-size: 9px; color: #999; margin-top: 5px; }

        .footer-line { position: absolute; bottom: 0; width: 100%; height: 8px; background: #007bff; }

        /* PRINT SETTINGS */
        .no-print { text-align: center; margin-top: 20px; margin-bottom: 20px; }
        .btn { padding: 10px 20px; border: none; border-radius: 50px; cursor: pointer; font-weight: bold; margin: 0 5px; text-decoration: none; display: inline-block; }
        .btn-primary { background: #007bff; color: white; box-shadow: 0 4px 6px rgba(0,123,255,0.3); }
        .btn-secondary { background: #6c757d; color: white; }

        @media print {
            .no-print { display: none; }
            body { background: white; margin: 0; }
            .id-card-wrapper { margin: 0; box-shadow: none; border: 1px solid #ccc; page-break-inside: avoid; }
        }
    </style>
</head>
<body>

    <div class="no-print">
        <a href="javascript:window.print()" class="btn btn-primary">🖨️ Cetak Kartu</a>
        <a href="javascript:window.close()" class="btn btn-secondary">Tutup</a>
    </div>

    <div class="id-card-wrapper">
        <div class="header-bg">
            <div class="school-name">{{ $school->name ?? 'SEKOLAH INDONESIA' }}</div>
            <div class="card-title">KARTU PELAJAR</div>
        </div>

        <div class="photo-wrapper">
            @if($student->avatar)
                <img src="{{ asset('storage/' . $student->avatar) }}" class="photo">
            @else
                <img src="https://ui-avatars.com/api/?name={{ urlencode($student->name) }}" class="photo">
            @endif
        </div>

        <div class="content">
            <div class="student-name">{{ $student->name }}</div>
            <div class="student-nis">NIS. {{ $student->nis }}</div>

            <div class="details">
                <table>
                    <tr><td>Kelas</td><td>: {{ $student->classroom->level ?? '' }} {{ $student->classroom->name ?? '-' }}</td></tr>
                    <tr><td>Gender</td><td>: {{ $student->gender == 'L' ? 'Laki-laki' : 'Perempuan' }}</td></tr>
                    <tr><td>Berlaku</td><td>: Selama Menjadi Siswa</td></tr>
                </table>
            </div>

            <div class="qr-section">
                <img src="data:image/png;base64, {!! base64_encode(QrCode::format('png')->size(100)->generate($student->qr_token)) !!}" class="qr-img">
                <div class="qr-label">Scan untuk Absensi</div>
            </div>
        </div>
        <div class="footer-line"></div>
    </div>

</body>
</html>