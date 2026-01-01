<!DOCTYPE html>
<html>
<head>
    <title>Laporan Absensi - {{ $className }}</title>
    <style>
        /* Margin Kertas: Kiri/Kanan 1cm, Atas/Bawah 1cm */
        @page { margin: 15px 25px; }
        
        body { font-family: sans-serif; color: #333; }
        
        /* Layout Tabel: Auto agar fleksibel, tapi kita kunci pakai width % */
        table { 
            width: 100%; 
            border-collapse: collapse; 
            font-size: 9px; /* Ukuran font standar isi tabel */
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
        
        /* 2. Kolom NAMA (28%) - Memberikan ruang yang SANGAT CUKUP */
        .col-nama { 
            width: 28%; 
            text-align: left; 
            padding-left: 5px; 
            white-space: normal; /* Izinkan turun baris jika nama sangat panjang */
        }

        /* 3. Kolom TANGGAL (1.8% x 31 hari = ~56%) */
        .w-date { 
            width: 1.8%; 
            font-size: 8px; /* Font tanggal diperkecil sedikit */
        } 
        
        /* 4. Kolom TOTAL (2.5% x 5 kolom = 12.5%) */
        .w-total { 
            width: 2.5%; 
            font-size: 8px; 
            background-color: #f2f2f2; 
        }

        /* --- SIMBOL & WARNA --- */
        .status-H { color: #000; font-weight: bold; } /* Titik / H */
        .status-T { color: #d39e00; font-weight: bold; }
        .status-S { color: #17a2b8; font-weight: bold; }
        .status-I { color: #007bff; font-weight: bold; }
        .status-A { color: #dc3545; font-weight: bold; }
        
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
        <h3>REKAPITULASI KEHADIRAN SISWA</h3>
        <p>Kelas: <strong>{{ $className }}</strong> &nbsp;|&nbsp; Periode: <strong>{{ \Carbon\Carbon::create()->month($month)->translatedFormat('F') }} {{ $year }}</strong></p>
    </div>

    <table>
        <thead>
            <tr>
                {{-- Header Baris 1 --}}
                <th rowspan="2" class="w-no">No</th>
                <th rowspan="2" class="col-nama" style="text-align: center;">Nama Siswa</th>
                <th colspan="{{ $daysInMonth }}">Tanggal</th>
                <th colspan="5" class="w-total">Total</th> 
            </tr>
            <tr>
                {{-- Header Baris 2 (Definisi Lebar Kolom diterapkan di sini) --}}
                @foreach($dates as $d)
                    <th class="w-date">{{ $d }}</th>
                @endforeach
                <th class="w-total">H</th>
                <th class="w-total">T</th>
                <th class="w-total">S</th> 
                <th class="w-total">I</th> 
                <th class="w-total">A</th>
            </tr>
        </thead>
        <tbody>
            @foreach($students as $student)
                @php 
                    $totalH = 0; $totalT = 0; $totalS = 0; $totalI = 0; $totalA = 0; 
                @endphp
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td class="col-nama">{{ $student->name }}</td>
                    
                    @foreach($dates as $d)
                        @php
                            $symbol = ''; 
                            $cssClass = '';
                            
                            if(isset($attendances[$student->id][$d])) {
                                $log = $attendances[$student->id][$d]->first();
                                
                                if ($log->status == 'Hadir') { 
                                    $symbol = '•'; $cssClass='status-H'; $totalH++; 
                                } elseif ($log->status == 'Terlambat') { 
                                    $symbol = 'T'; $cssClass='status-T'; $totalT++; 
                                } elseif ($log->status == 'Sakit') { 
                                    $symbol = 'S'; $cssClass='status-S'; $totalS++; 
                                } elseif ($log->status == 'Izin') { 
                                    $symbol = 'I'; $cssClass='status-I'; $totalI++; 
                                } elseif ($log->status == 'Alpha') { 
                                    $symbol = 'A'; $cssClass='status-A'; $totalA++; 
                                }
                            }
                        @endphp
                        <td class="{{ $cssClass }}" style="font-size: 9px;">{{ $symbol }}</td>
                    @endforeach

                    {{-- Kolom Total --}}
                    <td style="background-color: #f2f2f2;">{{ $totalH > 0 ? $totalH : '' }}</td>
                    <td style="background-color: #f2f2f2;">{{ $totalT > 0 ? $totalT : '' }}</td>
                    <td style="background-color: #f2f2f2;">{{ $totalS > 0 ? $totalS : '' }}</td>
                    <td style="background-color: #f2f2f2;">{{ $totalI > 0 ? $totalI : '' }}</td>
                    <td style="background-color: #f2f2f2; color: red;">{{ $totalA > 0 ? $totalA : '' }}</td>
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