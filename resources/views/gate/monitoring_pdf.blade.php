<!DOCTYPE html>
<html>
<head>
    <title>Laporan Harian Absensi</title>
    <style>
        @page { margin: 20px 25px; }
        body { font-family: sans-serif; color: #333; font-size: 10pt; }
        
        /* Table Style (Mirip report_pdf.blade.php) */
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #333; padding: 4px 5px; font-size: 9pt; vertical-align: middle; }
        th { background-color: #f0f0f0; text-align: center; font-weight: bold; }
        
        /* Helper Classes */
        .text-center { text-align: center; }
        .text-left { text-align: left; }
        .font-bold { font-weight: bold; }
        .text-danger { color: #dc3545; }
        .text-success { color: #28a745; }
        
        /* Summary Box Kecil di atas tabel */
        .summary-box { margin-bottom: 15px; border: 1px solid #ddd; padding: 10px; font-size: 9pt; }
        
        /* Tanda Tangan */
        .ttd-wrapper { margin-top: 30px; width: 100%; }
        .ttd-table { border: none; width: 100%; }
        .ttd-table td { border: none; text-align: center; }
    </style>
</head>
<body>

    @include('components.kop_surat')

    <div class="text-center" style="margin-bottom: 20px;">
        <h3 style="margin: 0; text-transform: uppercase; text-decoration: underline;">LAPORAN HARIAN ABSENSI SISWA</h3>
        <p style="margin: 5px 0;">
            Hari/Tanggal: <strong>{{ \Carbon\Carbon::parse($date)->isoFormat('dddd, D MMMM Y') }}</strong> &nbsp;|&nbsp; 
            Filter: <strong>{{ $className }}</strong>
        </p>
    </div>

    {{-- Ringkasan Statistik --}}
    <table style="width: 50%; margin-bottom: 15px; border: none;">
        <tr>
            <td style="border:none; padding: 0;"><strong>Total Data:</strong> {{ $summary['total'] }} Siswa</td>
            <td style="border:none; padding: 0; color: green;"><strong>Hadir:</strong> {{ $summary['hadir'] }}</td>
            <td style="border:none; padding: 0; color: orange;"><strong>Telat:</strong> {{ $summary['telat'] }}</td>
            <td style="border:none; padding: 0; color: blue;"><strong>Izin/Sakit:</strong> {{ $summary['izin'] }}</td>
            <td style="border:none; padding: 0; color: red;"><strong>Alpha:</strong> {{ $summary['alpha'] }}</td>
        </tr>
    </table>

    <table>
        <thead>
            <tr>
                <th width="5%">No</th>
                <th width="12%">Jam Masuk</th>
                <th width="12%">Jam Pulang</th>
                <th>Nama Siswa</th>
                <th width="15%">Kelas</th>
                <th width="15%">Status</th>
                <th width="15%">Ket</th>
            </tr>
        </thead>
        <tbody>
            @forelse($attendances as $item)
            <tr>
                <td class="text-center">{{ $loop->iteration }}</td>
                <td class="text-center">
                    {{ $item->check_in_time ? \Carbon\Carbon::parse($item->check_in_time)->format('H:i') : '-' }}
                </td>
                <td class="text-center">
                    {{ $item->check_out_time ? \Carbon\Carbon::parse($item->check_out_time)->format('H:i') : '-' }}
                </td>
                <td>
                    <span class="font-bold">{{ $item->user->name }}</span><br>
                    <small>NIS: {{ $item->user->nis }}</small>
                </td>
                <td class="text-center">
                    {{ $item->user->classroom->level ?? '' }} {{ $item->user->classroom->name ?? '' }}
                </td>
                <td class="text-center">
                    @if($item->status == 'Terlambat')
                        <span class="text-danger font-bold">TERLAMBAT</span>
                    @elseif($item->status == 'Hadir')
                        <span class="text-success font-bold">HADIR</span>
                    @else
                        {{ $item->status }}
                    @endif
                </td>
                <td class="text-center" style="font-size: 8pt;">
                    {{ $item->device_info ?? '-' }}
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="7" class="text-center" style="padding: 20px;">Tidak ada data absensi pada tanggal ini.</td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <div class="ttd-wrapper">
        <table class="ttd-table">
            <tr>
                <td width="70%"></td>
                <td width="30%">
                    Jakarta, {{ \Carbon\Carbon::now()->translatedFormat('d F Y') }}<br>
                    Mengetahui,<br>
                    Kepala Sekolah
                    <br><br><br><br>
                    <strong>{{ $school->headmaster_name ?? '.........................' }}</strong><br>
                    NIP. {{ $school->headmaster_nip ?? '-' }}
                </td>
            </tr>
        </table>
    </div>

</body>
</html>