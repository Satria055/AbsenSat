<!DOCTYPE html>
<html>
<head>
    <title>Rekap Aktivitas Mengajar</title>
    <style>
        /* Margin Kertas: Kiri/Kanan 1cm, Atas/Bawah 1cm */
        @page { margin: 15px 25px; }
        
        body { font-family: sans-serif; color: #333; }
        
        /* Layout Tabel: Auto agar fleksibel, tapi kita kunci pakai width % */
        table { 
            width: 100%; 
            border-collapse: collapse; 
            font-size: 9px; 
        }
        
        th, td { 
            border: 0.5px solid #000; 
            padding: 3px 1px; 
            text-align: center; 
            vertical-align: middle;
            line-height: 1.1;
        }
        
        /* Header Tabel */
        th { 
            background-color: #e8e8e8;
            font-weight: bold; 
            height: 25px;
        }

        /* --- PENGATURAN LEBAR KOLOM (PERSENTASE) --- */
        
        /* 1. Kolom NO (3%) */
        .w-no { width: 3%; }
        
        /* 2. Kolom NAMA (30%) - Lebar cukup luas untuk nama guru */
        .col-nama { 
            width: 30%; 
            text-align: left; 
            padding-left: 5px; 
            white-space: normal; 
        }

        /* 3. Kolom TANGGAL (1.9% x 31 hari = ~59%) */
        .w-date { 
            width: 1.9%; 
            font-size: 8px; 
        } 
        
        /* 4. Kolom TOTAL (8%) - Sisa ruang agar angka total terlihat jelas */
        .w-total { 
            width: 8%; 
            font-size: 9px; 
            background-color: #e3f2fd; 
        }

        /* --- VISUALISASI SEL --- */
        .filled { 
            background-color: #e8f5e9; /* Hijau Muda Lembut */
            font-weight: bold; 
            color: #2e7d32; 
        } 
        
        /* Layout Judul */
        .title-section { text-align: center; margin-bottom: 15px; }
        .title-section h3 { margin: 0; font-size: 14px; text-transform: uppercase; text-decoration: underline; }
        .title-section p { margin: 3px 0; font-size: 10px; }

        /* Tanda Tangan */
        .ttd-wrapper { width: 100%; margin-top: 20px; font-size: 10px; }
        .ttd-table { width: 100%; border: none; }
        .ttd-table td { border: none; text-align: center; vertical-align: top; }
        
        /* Baris Zebra */
        tr:nth-child(even) { background-color: #fbfbfb; }
    </style>
</head>
<body>

    @include('components.kop_surat')

    <div class="title-section">
        <h3>REKAPITULASI AKTIVITAS MENGAJAR</h3>
        <p>Periode: <strong>{{ \Carbon\Carbon::create()->month($month)->translatedFormat('F') }} {{ $year }}</strong></p>
    </div>

    <table>
        <thead>
            <tr>
                <th class="w-no">No</th>
                <th class="col-nama">Nama Guru</th>
                {{-- Header Tanggal --}}
                @foreach($dates as $d) 
                    <th class="w-date">{{ $d }}</th> 
                @endforeach
                <th class="w-total">Total</th>
            </tr>
        </thead>
        <tbody>
            @foreach($teachers as $guru)
                @php $totalSesi = 0; @endphp
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td class="col-nama">{{ $guru->name }}</td>
                    
                    @foreach($dates as $d)
                        @php
                            $count = $recap[$guru->id][$d] ?? 0;
                            $totalSesi += $count;
                        @endphp
                        {{-- Jika ada sesi, beri warna background (filled) --}}
                        <td class="{{ $count > 0 ? 'filled' : '' }}">
                            {{ $count > 0 ? $count : '' }}
                        </td>
                    @endforeach

                    {{-- Kolom Total --}}
                    <td class="w-total">{{ $totalSesi }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    {{-- Area Tanda Tangan --}}
    <div class="ttd-wrapper">
        <table class="ttd-table">
            <tr>
                <td width="70%"></td> <td width="30%">
                    <p style="margin-bottom: 60px;">
                        Jakarta, {{ \Carbon\Carbon::now()->translatedFormat('d F Y') }}<br>
                        Mengetahui,<br>
                        Kepala Sekolah
                    </p>
                    <p style="margin: 0; font-weight: bold; text-decoration: underline;">
                        {{ $school->headmaster_name ?? '.........................' }}
                    </p>
                    <p style="margin: 2px 0;">
                        NIP. {{ $school->headmaster_nip ?? '-' }}
                    </p>
                </td>
            </tr>
        </table>
    </div>

</body>
</html>