<!DOCTYPE html>
<html>
<head>
    <title>Laporan Jurnal Mengajar</title>
    <style>
        @page { margin: 15px 25px; }
        body { font-family: sans-serif; color: #333; }
        
        table { width: 100%; border-collapse: collapse; font-size: 9px; }
        th, td { 
            border: 0.5px solid #000; 
            padding: 4px 3px; 
            text-align: left; 
            vertical-align: top; /* Rata atas agar teks panjang terlihat rapi */
            line-height: 1.2;
        }
        
        th { 
            background-color: #e8e8e8; 
            font-weight: bold; 
            text-align: center;
            vertical-align: middle;
            height: 25px;
        }

        /* --- LEBAR KOLOM --- */
        .w-no { width: 4%; text-align: center; }
        .w-date { width: 12%; }
        .w-guru { width: 20%; }
        .w-materi { width: 35%; } /* Paling lebar untuk isi jurnal */
        .w-absensi { width: 15%; font-size: 8px; }
        .w-paraf { width: 14%; }

        /* Helpers */
        .text-center { text-align: center; }
        .text-bold { font-weight: bold; }
        .badge-status { 
            display: inline-block; 
            margin-right: 2px;
            font-weight: bold;
        }
        
        /* Judul */
        .title-section { text-align: center; margin-bottom: 20px; }
        .title-section h3 { margin: 0; font-size: 14px; text-transform: uppercase; text-decoration: underline; }
        .title-section p { margin: 3px 0; font-size: 10px; }

        /* Tanda Tangan */
        .ttd-wrapper { width: 100%; margin-top: 20px; font-size: 10px; }
        tr:nth-child(even) { background-color: #fbfbfb; }
    </style>
</head>
<body>

    @include('components.kop_surat')

    <div class="title-section">
        <h3>LAPORAN JURNAL MENGAJAR</h3>
        <p>Periode: <strong>{{ \Carbon\Carbon::parse($startDate)->isoFormat('D MMMM Y') }}</strong> s/d <strong>{{ \Carbon\Carbon::parse($endDate)->isoFormat('D MMMM Y') }}</strong></p>
        @if($classroomId)
            @php $cls = $classrooms->find($classroomId); @endphp
            <p>Kelas: {{ $cls->level }} {{ $cls->name }}</p>
        @endif
    </div>

    <table>
        <thead>
            <tr>
                <th class="w-no">No</th>
                <th class="w-date">Waktu</th>
                <th class="w-guru">Guru & Mapel</th>
                <th class="w-materi">Materi / Topik Pembelajaran</th>
                <th class="w-absensi">Ketidakhadiran</th>
                <th class="w-paraf">Paraf</th>
            </tr>
        </thead>
        <tbody>
            @forelse($journals as $journal)
            <tr>
                <td class="w-no">{{ $loop->iteration }}</td>
                
                <td>
                    <span class="text-bold">{{ \Carbon\Carbon::parse($journal->date)->isoFormat('dddd, D MMM') }}</span><br>
                    <small>Jam: {{ \Carbon\Carbon::parse($journal->start_time)->format('H:i') }}</small>
                </td>
                
                <td>
                    <span class="text-bold">{{ $journal->teacher->name }}</span><br>
                    <span style="color: #555;">{{ $journal->subject->name }}</span><br>
                    <small>Kelas: {{ $journal->classroom->level }} {{ $journal->classroom->name }}</small>
                </td>
                
                <td>
                    {{ $journal->topic }}
                    @if($journal->notes)
                        <br><em style="font-size: 8px; color: #666;">Catatan: {{ $journal->notes }}</em>
                    @endif
                </td>
                
                <td>
                    {{-- Rekap Absensi Ringkas --}}
                    @php
                        $sakit = $journal->countStatus('S');
                        $izin = $journal->countStatus('I');
                        $alpha = $journal->countStatus('A');
                    @endphp

                    @if($sakit + $izin + $alpha == 0)
                        <div class="text-center">- Nihil -</div>
                    @else
                        @if($sakit > 0) <div>Sakit: {{ $sakit }}</div> @endif
                        @if($izin > 0) <div>Izin: {{ $izin }}</div> @endif
                        @if($alpha > 0) <div style="color: red;">Alpha: {{ $alpha }}</div> @endif
                    @endif
                </td>

                <td class="text-center">
                    {{-- Kolom kosong untuk paraf fisik guru/kepsek --}}
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6" class="text-center" style="padding: 20px;">Tidak ada data jurnal pada periode ini.</td>
            </tr>
            @endforelse
        </tbody>
    </table>

    {{-- Area Tanda Tangan --}}
    <div class="ttd-wrapper">
        <table style="border: none;">
            <tr style="background: none;">
                <td style="border: none; width: 70%;"></td>
                <td style="border: none; width: 30%; text-align: center;">
                    <p style="margin-bottom: 60px;">
                        Jakarta, {{ date('d F Y') }}<br>
                        Mengetahui,<br>Kepala Sekolah
                    </p>
                    <p style="margin: 0; font-weight: bold; text-decoration: underline;">
                        {{ $school->headmaster_name ?? '.........................' }}
                    </p>
                    <p style="margin: 2px 0;">NIP. {{ $school->headmaster_nip ?? '-' }}</p>
                </td>
            </tr>
        </table>
    </div>

</body>
</html>