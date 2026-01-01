<!DOCTYPE html>
<html>
<head>
    <title>Cetak Kartu Massal</title>
    <style>
        @page { margin: 20px; size: A4; }
        body { font-family: 'Segoe UI', Arial, sans-serif; -webkit-print-color-adjust: exact; }
        
        /* Grid Container */
        .container { width: 100%; }
        
        /* Kartu Massal (Lebih kecil sedikit agar muat) */
        .card-box {
            width: 46%; /* 2 Kolom */
            height: 300px; /* Tinggi disesuaikan agar muat +- 4 baris per halaman */
            float: left;
            margin: 10px 1.5%;
            border: 1px solid #ccc;
            border-radius: 8px;
            overflow: hidden;
            position: relative;
            page-break-inside: avoid;
            background: #fff;
        }

        /* Desain Header Minimalis */
        .header { background: #007bff; height: 50px; color: white; text-align: center; padding-top: 8px; }
        .header h3 { margin: 0; font-size: 14px; text-transform: uppercase; letter-spacing: 1px; }
        .header p { margin: 0; font-size: 9px; opacity: 0.8; }

        /* Konten */
        .body { padding: 10px; display: flex; align-items: flex-start; }
        
        .photo { width: 80px; height: 80px; object-fit: cover; border-radius: 50%; border: 3px solid #eee; margin-right: 15px; }
        
        .info { flex: 1; text-align: left; }
        .name { font-size: 14px; font-weight: bold; margin-bottom: 3px; color: #333; height: 35px; overflow: hidden; line-height: 1.2; }
        .nis { font-size: 11px; background: #eee; padding: 2px 8px; border-radius: 10px; display: inline-block; margin-bottom: 5px; font-weight: 600; }
        
        .meta { font-size: 10px; color: #555; }
        .meta tr td { padding: 1px 0; }

        .qr-area {
            position: absolute; bottom: 10px; right: 10px; text-align: right;
        }
        .qr-area img { width: 60px; height: 60px; }

        /* Clearfix */
        .clearfix { clear: both; }
        .page-break { page-break-after: always; clear: both; }
    </style>
</head>
<body>

    <div class="container">
        @foreach($students as $index => $student)
            <div class="card-box">
                <div class="header">
                    <h3>KARTU PELAJAR</h3>
                    <p>{{ $school->name ?? 'SEKOLAH INDONESIA' }}</p>
                </div>
                
                <div class="body">
                    @if($student->avatar)
                        <img src="{{ public_path('storage/' . $student->avatar) }}" class="photo">
                    @else
                        <img src="https://ui-avatars.com/api/?name={{ urlencode($student->name) }}" class="photo">
                    @endif

                    <div class="info">
                        <div class="name">{{ $student->name }}</div>
                        <div class="nis">{{ $student->nis }}</div>
                        
                        <table class="meta">
                            <tr><td width="40">Kelas</td><td>: {{ $classroom->level }} {{ $classroom->name }}</td></tr>
                            <tr><td>L/P</td><td>: {{ $student->gender }}</td></tr>
                        </table>
                    </div>
                </div>

                <div class="qr-area">
                    <img src="data:image/png;base64, {!! base64_encode(QrCode::format('png')->size(100)->generate($student->qr_token)) !!}">
                </div>
            </div>

            {{-- Logic Grid 2 Kolom --}}
            @if(($index + 1) % 2 == 0) <div class="clearfix"></div> @endif
            
            {{-- Logic Halaman Baru (Misal setiap 8 kartu) --}}
            @if(($index + 1) % 8 == 0) <div class="page-break"></div> @endif
        @endforeach
    </div>

</body>
</html>