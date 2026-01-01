<style>
    .kop-container {
        width: 100%;
        margin-bottom: 20px;
        /* Garis bawah ganda (tebal-tipis) khas surat resmi */
        border-bottom: 3px double #333; 
        padding-bottom: 10px;
    }
    .kop-table {
        width: 100%;
        border-collapse: collapse;
        border: none;
        margin-bottom: 5px;
    }
    .kop-table td {
        border: none;
        vertical-align: middle;
    }
    .logo-cell {
        width: 15%; /* Lebar area logo */
        text-align: left;
    }
    .text-cell {
        width: 70%;
        text-align: center;
    }
    .empty-cell {
        width: 15%; /* Penyeimbang kanan agar teks benar-benar di tengah */
    }
    .school-name {
        font-size: 16pt; /* Ukuran font besar untuk nama sekolah */
        font-weight: bold;
        text-transform: uppercase;
        margin: 0;
        font-family: 'Times New Roman', serif; /* Font resmi */
    }
    .school-address {
        font-size: 10pt;
        margin: 5px 0;
    }
    .school-contact {
        font-size: 9pt;
        font-style: italic;
    }
</style>

<div class="kop-container">
    <table class="kop-table">
        <tr>
            <td class="logo-cell">
                @if(isset($school) && $school->logo)
                    {{-- Gunakan public_path agar dompdf bisa membaca gambar lokal --}}
                    <img src="{{ public_path('storage/' . $school->logo) }}" style="height: 80px; width: auto;">
                @else
                    {{-- Placeholder jika tidak ada logo --}}
                    <div style="width: 80px; height: 80px; border: 1px dashed #ccc; text-align: center; line-height: 80px; font-size: 10px; color: #999;">
                        NO LOGO
                    </div>
                @endif
            </td>
            <td class="text-cell">
                <h1 class="school-name">{{ $school->name ?? 'PEMERINTAH KABUPATEN/KOTA' }}</h1>
                <div class="school-address">
                    {{ $school->address ?? 'Alamat Sekolah Belum Diatur' }}
                </div>
                <div class="school-contact">
                    Telp: {{ $school->phone ?? '-' }} | Email: {{ $school->email ?? '-' }} | Web: {{ $school->website ?? '-' }}
                </div>
            </td>
            <td class="empty-cell"></td> {{-- Penyeimbang --}}
        </tr>
    </table>
</div>