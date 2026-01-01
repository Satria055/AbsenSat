<!DOCTYPE html>
<html>
<head>
    <title>Log Kehadiran Guru</title>
    <style>
        @page { margin: 15px 25px; }
        body { font-family: sans-serif; color: #333; }
        
        table { width: 100%; border-collapse: collapse; font-size: 10px; }
        th, td { 
            border: 0.5px solid #000; 
            padding: 5px; 
            text-align: left; 
            vertical-align: middle;
        }
        th { background-color: #e8e8e8; font-weight: bold; text-align: center; height: 25px; }

        /* Kolom */
        .w-no { width: 5%; text-align: center; }
        .w-jam { width: 20%; text-align: center; }
        .w-nama { width: 40%; }
        .w-status { width: 15%; text-align: center; }
        .w-ket { width: 20%; font-style: italic; color: #555; }

        /* Status Warna Teks */
        .st-H { color: #000; }
        .st-T { color: #d39e00; font-weight: bold; }
        .st-S { color: #17a2b8; font-weight: bold; }
        .st-I { color: #007bff; font-weight: bold; }
        .st-A { color: #dc3545; font-weight: bold; }

        .title-section { text-align: center; margin-bottom: 20px; }
        .title-section h3 { margin: 0; font-size: 14px; text-transform: uppercase; text-decoration: underline; }
        .title-section p { margin: 3px 0; font-size: 10px; }
    </style>
</head>
<body>

    @include('components.kop_surat')

    <div class="title-section">
        <h3>LAPORAN HARIAN KEHADIRAN GURU</h3>
        <p>Tanggal: <strong>{{ \Carbon\Carbon::parse($date)->isoFormat('dddd, D MMMM Y') }}</strong></p>
    </div>

    <table>
        <thead>
            <tr>
                <th class="w-no">No</th>
                <th class="w-jam">Jam Masuk / Pulang</th>
                <th class="w-nama">Nama Guru</th>
                <th class="w-status">Status</th>
                <th class="w-ket">Keterangan</th>
            </tr>
        </thead>
        <tbody>
            @forelse($attendances as $row)
            <tr>
                <td class="w-no">{{ $loop->iteration }}</td>
                
                <td class="w-jam">
                    @if($row->status == 'Hadir' || $row->status == 'Terlambat')
                        {{ $row->check_in_time }} - {{ $row->check_out_time ?? '...' }}
                    @else
                        -
                    @endif
                </td>

                <td class="w-nama">
                    <strong>{{ $row->user->name }}</strong><br>
                    <span style="font-size: 8px;">NIP: {{ $row->user->nip ?? '-' }}</span>
                </td>

                <td class="w-status">
                    @if($row->status == 'Hadir') <span class="st-H">HADIR</span>
                    @elseif($row->status == 'Terlambat') <span class="st-T">TERLAMBAT</span>
                    @elseif($row->status == 'Sakit') <span class="st-S">SAKIT</span>
                    @elseif($row->status == 'Izin') <span class="st-I">IZIN</span>
                    @elseif($row->status == 'Dinas Luar') <span class="st-D">DINAS</span>
                    @else <span class="st-A">ALPHA</span>
                    @endif
                </td>

                <td class="w-ket">
                    @if($row->status == 'Sakit' || $row->status == 'Izin')
                        Via E-Izin
                    @elseif($row->device_info)
                        {{ $row->device_info }}
                    @else
                        -
                    @endif
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="5" class="text-center" style="padding: 20px;">Belum ada data kehadiran pada tanggal ini.</td>
            </tr>
            @endforelse
        </tbody>
    </table>

    {{-- Area Tanda Tangan --}}
    <div style="width: 100%; margin-top: 30px; font-size: 10px;">
        <table style="border: none;">
            <tr style="background: none;">
                <td style="border: none; width: 70%;"></td>
                <td style="border: none; width: 30%; text-align: center;">
                    <p style="margin-bottom: 60px;">
                        Jakarta, {{ \Carbon\Carbon::parse($date)->isoFormat('D MMMM Y') }}<br>
                        Petugas Piket / Pemeriksa
                    </p>
                    <p style="margin: 0; font-weight: bold; text-decoration: underline;">
                        ( ..................................... )
                    </p>
                </td>
            </tr>
        </table>
    </div>

</body>
</html>