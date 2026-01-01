<div class="table-responsive">
    <table class="table table-hover text-nowrap table-striped">
        <thead class="bg-light">
            <tr>
                <th style="width: 5%" class="text-center">No</th>
                <th style="width: 15%">Hari</th>
                <th class="text-center">Jam Masuk</th>
                <th class="text-center">Batas Terlambat</th>
                <th class="text-center">Jam Pulang</th>
                <th class="text-center">Akhir Scan</th>
                <th style="width: 10%" class="text-center">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($rules as $rule)
            <tr>
                <td class="align-middle text-center">{{ $loop->iteration }}</td>
                
                {{-- Kolom Hari --}}
                <td class="align-middle">
                    <span class="font-weight-bold text-uppercase text-dark" style="letter-spacing: 1px;">
                        {{ $rule->day_of_week }}
                    </span>
                </td>
                
                {{-- Jam Masuk --}}
                <td class="text-center align-middle">
                    <span class="badge badge-success px-3 py-2 shadow-sm">
                        <i class="fas fa-sign-in-alt mr-1"></i> {{ substr($rule->check_in_start, 0, 5) }}
                    </span>
                    <div class="small text-muted mt-1">s/d {{ substr($rule->check_in_end, 0, 5) }}</div>
                </td>
                
                {{-- Batas Terlambat (Crucial Info) --}}
                <td class="text-center align-middle">
                    <span class="badge badge-danger px-3 py-2 shadow-sm">
                        <i class="fas fa-exclamation-circle mr-1"></i> {{ substr($rule->late_limit, 0, 5) }}
                    </span>
                    <div class="text-xs text-danger mt-1 font-weight-bold">Lewat jam ini = Telat</div>
                </td>

                {{-- Jam Pulang --}}
                <td class="text-center align-middle">
                    <span class="badge badge-info px-3 py-2 shadow-sm">
                        <i class="fas fa-sign-out-alt mr-1"></i> {{ substr($rule->check_out_start, 0, 5) }}
                    </span>
                    <div class="small text-muted mt-1">s/d {{ substr($rule->check_out_end, 0, 5) }}</div>
                </td>
                
                {{-- Batas Akhir Scan --}}
                <td class="text-center align-middle">
                    <span class="badge badge-light border px-2">
                        <i class="far fa-clock mr-1"></i> 
                        {{ substr($rule->check_out_end, 0, 5) }}
                    </span>
                </td>
                
                {{-- Tombol Aksi --}}
                <td class="text-center align-middle">
                    <a href="{{ route('admin.attendance-rules.edit', $rule->id) }}" class="btn btn-warning btn-sm shadow-sm" title="Edit Aturan">
                        <i class="fas fa-edit text-white"></i>
                    </a>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>