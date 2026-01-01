<!DOCTYPE html>
<html>
<head>
    <title>Rekap Izin Guru</title>
    <style>
        @page { margin: 15px 25px; }
        body { font-family: sans-serif; color: #333; }
        
        table { width: 100%; border-collapse: collapse; font-size: 9px; }
        th, td { 
            border: 0.5px solid #000; 
            padding: 4px; 
            text-align: left; 
            vertical-align: top;
            line-height: 1.2;
        }
        th { background-color: #e8e8e8; font-weight: bold; text-align: center; height: 25px; }

        /* Lebar Kolom Proporsional */
        .w-no { width: 4%; text-align: center; }
        .w-tgl { width: 12%; }
        .w-nama { width: 20%; }
        .w-alasan { width: 8%; text-align: center; }
        .w-ket { width: 25%; }
        .w-tugas { width: 20%; }
        .w-status { width: 11%; text-align: center; }

        /* Badge Status (Text Only untuk PDF) */
        .st-S { color: #d39e00; font-weight: bold; } /* Sakit */
        .st-I { color: #17a2b8; font-weight: bold; } /* Izin */
        .st-D { color: #007bff; font-weight: bold; } /* Dinas */
        
        .st-app { color: #28a745; font-weight: bold; } /* Approved */
        .st-pen { color: #ffc107; font-weight: bold; } /* Pending */
        .st-rej { color: #dc3545; font-weight: bold; } /* Rejected */

        .title-section { text-align: center; margin-bottom: 20px; }
        .title-section h3 { margin: 0; font-size: 14px; text-transform: uppercase; text-decoration: underline; }
        .title-section p { margin: 3px 0; font-size: 10px; }
    </style>
</head>
<body>

    @include('components.kop_surat')

    <div class="title-section">
        <h3>REKAPITULASI PERIZINAN GURU</h3>
        <p>Periode: <strong>{{ \Carbon\Carbon::create()->month($month)->translatedFormat('F') }} {{ $year }}</strong></p>
        @if($status)
            <p>Filter Status: {{ ucfirst($status) }}</p>
        @endif
    </div>

    <table>
        <thead>
            <tr>
                <th class="w-no">No</th>
                <th class="w-tgl">Tanggal</th>
                <th class="w-nama">Nama Guru</th>
                <th class="w-alasan">Jenis</th>
                <th class="w-ket">Keterangan</th>
                <th class="w-tugas">Tugas (Guru Piket)</th>
                <th class="w-status">Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse($permissions as $p)
            <tr>
                <td class="w-no">{{ $loop->iteration }}</td>
                
                <td class="w-tgl">
                    {{ \Carbon\Carbon::parse($p->date)->isoFormat('dddd, D MMM Y') }}
                </td>

                <td class="w-nama">
                    <strong>{{ $p->user->name }}</strong><br>
                    <span style="font-size: 8px;">NIP: {{ $p->user->nip ?? '-' }}</span>
                </td>

                <td class="w-alasan">
                    @if($p->reason == 'S') <span class="st-S">SAKIT</span>
                    @elseif($p->reason == 'I') <span class="st-I">IZIN</span>
                    @elseif($p->reason == 'D') <span class="st-D">DINAS</span>
                    @endif
                </td>

                <td class="w-ket">
                    {{ $p->description }}
                </td>

                <td class="w-tugas">
                    @if($p->note_for_substitute)
                        {{ Str::limit($p->note_for_substitute, 100) }}
                    @else
                        <span style="font-style: italic; color: #777;">- Tidak ada pesan -</span>
                    @endif
                </td>

                <td class="w-status">
                    @if($p->status == 'approved') <span class="st-app">DISETUJUI</span>
                    @elseif($p->status == 'pending') <span class="st-pen">MENUNGGU</span>
                    @elseif($p->status == 'rejected') <span class="st-rej">DITOLAK</span>
                    @endif
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="7" style="text-align: center; padding: 20px;">Tidak ada data perizinan pada periode ini.</td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <div style="width: 100%; margin-top: 20px; font-size: 10px;">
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