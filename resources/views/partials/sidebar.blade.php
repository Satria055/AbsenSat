<aside class="main-sidebar sidebar-light-primary elevation-4">
    <a href="{{ route('dashboard') }}" class="brand-link">
        @if(isset($school) && $school->logo)
            <img src="{{ asset('storage/' . $school->logo) }}" alt="Logo" class="brand-image img-circle elevation-3" style="opacity: .8; width: 33px; height: 33px; object-fit: cover;">
        @else
            <img src="https://adminlte.io/themes/v3/dist/img/AdminLTELogo.png" alt="Logo Default" class="brand-image img-circle elevation-3" style="opacity: .8">
        @endif
        <span class="brand-text font-weight-light" style="font-size: 0.9rem;">
            {{ Str::limit($school->name ?? 'Sistem Absensi', 20) }}
        </span>
    </a>

    <div class="sidebar">
        <div class="user-panel mt-3 pb-3 mb-3 d-flex">
            <div class="image">
                @if(auth()->user()->avatar)
                    <img src="{{ asset('storage/' . auth()->user()->avatar) }}" class="img-circle elevation-2" alt="User Image" style="width: 35px; height: 35px; object-fit: cover;">
                @else
                    <img src="https://ui-avatars.com/api/?name={{ urlencode(auth()->user()->name ?? 'A') }}&background=random" class="img-circle elevation-2" alt="User Image">
                @endif
            </div>
            <div class="info">
                <a href="#" class="d-block text-truncate" style="max-width: 160px;">{{ auth()->user()->name ?? 'Guest' }}</a>
                <small class="text-muted"><i class="fas fa-circle text-success text-xs mr-1"></i> {{ auth()->user()->roles->pluck('name')->first() }}</small>
            </div>
        </div>

        <nav class="mt-2">
            <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
                
                <li class="nav-item">
                    <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                        <i class="nav-icon fas fa-tachometer-alt"></i>
                        <p>Dashboard</p>
                    </a>
                </li>

                @role('admin')
                
                <li class="nav-item {{ request()->is('admin/academic-years*', 'admin/classrooms*', 'admin/subjects*', 'admin/study-periods*') ? 'menu-open' : '' }}">
                    <a href="#" class="nav-link {{ request()->is('admin/academic-years*', 'admin/classrooms*', 'admin/subjects*', 'admin/study-periods*') ? 'active' : '' }}">
                        <i class="nav-icon fas fa-database"></i>
                        <p>Data Master <i class="right fas fa-angle-left"></i></p>
                    </a>
                    <ul class="nav nav-treeview">
                        <li class="nav-item">
                            <a href="{{ route('admin.academic-years.index') }}" class="nav-link {{ request()->routeIs('admin.academic-years.*') ? 'active' : '' }}">
                                <i class="far fa-circle nav-icon"></i> <p>Tahun Ajaran</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('admin.classrooms.index') }}" class="nav-link {{ request()->routeIs('admin.classrooms.*') ? 'active' : '' }}">
                                <i class="far fa-circle nav-icon"></i> <p>Data Kelas</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('admin.subjects.index') }}" class="nav-link {{ request()->routeIs('admin.subjects.*') ? 'active' : '' }}">
                                <i class="far fa-circle nav-icon"></i> <p>Mata Pelajaran</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('admin.study-periods.index') }}" class="nav-link {{ request()->routeIs('admin.study-periods.*') ? 'active' : '' }}">
                                <i class="far fa-circle nav-icon"></i> <p>Jam Pembelajaran</p>
                            </a>
                        </li>
                    </ul>
                </li>

                <li class="nav-item {{ request()->is('admin/teachers*', 'admin/students*', 'admin/administrators*') ? 'menu-open' : '' }}">
                    <a href="#" class="nav-link {{ request()->is('admin/teachers*', 'admin/students*', 'admin/administrators*') ? 'active' : '' }}">
                        <i class="nav-icon fas fa-users-cog"></i>
                        <p>Manajemen User <i class="right fas fa-angle-left"></i></p>
                    </a>
                    <ul class="nav nav-treeview">
                        <li class="nav-item">
                            <a href="{{ route('admin.teachers.index') }}" class="nav-link {{ request()->routeIs('admin.teachers.*') ? 'active' : '' }}">
                                <i class="far fa-circle nav-icon"></i> <p>Data Guru</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('admin.students.index') }}" class="nav-link {{ request()->routeIs('admin.students.*') ? 'active' : '' }}">
                                <i class="far fa-circle nav-icon"></i> <p>Data Siswa</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('admin.administrators.index') }}" class="nav-link {{ request()->routeIs('admin.administrators.*') ? 'active' : '' }}">
                                <i class="far fa-circle nav-icon"></i> <p>Administrator</p>
                            </a>
                        </li>
                    </ul>
                </li>

                <li class="nav-header">AKADEMIK</li>
                <li class="nav-item">
                    <a href="{{ route('calendar.index') }}" class="nav-link {{ request()->routeIs('calendar.*') ? 'active' : '' }}">
                        <i class="nav-icon far fa-calendar-alt"></i>
                        <p>Kalender Pendidikan</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('admin.promotions.index') }}" class="nav-link {{ request()->routeIs('admin.promotions.*') ? 'active' : '' }}">
                        <i class="nav-icon fas fa-level-up-alt"></i>
                        <p>Kenaikan Kelas</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('admin.schedules.index') }}" class="nav-link {{ request()->routeIs('admin.schedules.*') ? 'active' : '' }}">
                        <i class="nav-icon far fa-calendar-check"></i>
                        <p>Jadwal Pelajaran</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('admin.attendance-rules.index') }}" class="nav-link {{ request()->routeIs('admin.attendance-rules.*') ? 'active' : '' }}">
                        <i class="nav-icon fas fa-cog"></i>
                        <p>Aturan Jam Kerja</p>
                    </a>
                </li>

                <li class="nav-item {{ request()->is('admin/gate*', 'admin/permissions*') ? 'menu-open' : '' }}">
                    <a href="#" class="nav-link {{ request()->is('admin/gate*', 'admin/permissions*') ? 'active' : '' }}">
                        <i class="nav-icon fas fa-id-card-alt"></i>
                        <p>Absensi Siswa <i class="right fas fa-angle-left"></i></p>
                    </a>
                    <ul class="nav nav-treeview">
                        <li class="nav-item">
                            <a href="{{ route('admin.gate.scanner') }}" class="nav-link" target="_blank">
                                <i class="fas fa-qrcode nav-icon"></i> <p>Buka Scanner</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('admin.gate.index') }}" class="nav-link {{ request()->routeIs('admin.gate.index') ? 'active' : '' }}">
                                <i class="far fa-circle nav-icon"></i> <p>Monitoring Harian</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('admin.gate.report') }}" class="nav-link {{ request()->routeIs('admin.gate.report') ? 'active' : '' }}">
                                <i class="far fa-circle nav-icon"></i> <p>Laporan Bulanan</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('admin.permissions.index') }}" class="nav-link {{ request()->routeIs('admin.permissions.*') ? 'active' : '' }}">
                                <i class="nav-icon fas fa-envelope-open-text"></i>
                                <p>Persetujuan Izin</p>
                            </a>
                        </li>
                    </ul>
                </li>

                <li class="nav-item {{ request()->is('admin/teacher-attendance*', 'admin/teacher-report*', 'admin/journal*', 'admin/teaching*', 'admin/teacher-permissions*') ? 'menu-open' : '' }}">
                    <a href="#" class="nav-link {{ request()->is('admin/teacher-attendance*', 'admin/teacher-report*', 'admin/journal*', 'admin/teaching*', 'admin/teacher-permissions*') ? 'active' : '' }}">
                        <i class="nav-icon fas fa-chalkboard-teacher"></i>
                        <p>Monitoring Guru <i class="right fas fa-angle-left"></i></p>
                    </a>
                    <ul class="nav nav-treeview">
                        <li class="nav-item">
                            <a href="{{ route('admin.teacher-attendance.index') }}" class="nav-link {{ request()->routeIs('admin.teacher-attendance.*') ? 'active' : '' }}">
                                <i class="far fa-circle nav-icon"></i> <p>Log Kehadiran</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('admin.teacher-report.index') }}" class="nav-link {{ request()->routeIs('admin.teacher-report.*') ? 'active' : '' }}">
                                <i class="far fa-circle nav-icon"></i> <p>Rekap Kehadiran</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('admin.journal-report.index') }}" class="nav-link {{ request()->routeIs('admin.journal-report.*') ? 'active' : '' }}">
                                <i class="far fa-circle nav-icon"></i> <p>Data Jurnal</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('admin.teaching-recap.index') }}" class="nav-link {{ request()->routeIs('admin.teaching-recap.*') ? 'active' : '' }}">
                                <i class="far fa-circle nav-icon"></i> <p>Rekap Aktivitas</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('admin.teacher-permissions.index') }}" class="nav-link {{ request()->routeIs('admin.teacher-permissions.*') ? 'active' : '' }}">
                                <i class="far fa-circle nav-icon"></i> <p>Approval Izin</p>
                            </a>
                        </li>
                    </ul>
                </li>
                
                <li class="nav-header">PENGATURAN</li>
                <li class="nav-item">
                    <a href="{{ route('admin.school-profile.index') }}" class="nav-link {{ request()->routeIs('admin.school-profile.*') ? 'active' : '' }}">
                        <i class="nav-icon fas fa-school"></i> <p>Identitas Sekolah</p>
                    </a>
                </li>
                @endrole

                @role('guru')
                
                {{-- A. MENU UTAMA MENGAJAR --}}
                <li class="nav-header">TUGAS PIKET</li>
                
                <li class="nav-item">
                    <a href="{{ route('admin.gate.scanner') }}" class="nav-link" target="_blank">
                        <i class="nav-icon fas fa-qrcode text-danger"></i>
                        <p>Scan Masuk/Pulang</p>
                    </a>
                </li>
                <li class="nav-header">AKTIVITAS MENGAJAR</li>
                
                <li class="nav-item">
                    <a href="{{ route('teacher-attendance.create') }}" class="nav-link {{ request()->routeIs('teacher-attendance.*') ? 'active' : '' }}">
                        <i class="nav-icon fas fa-fingerprint text-warning"></i>
                        <p>Absen Masuk (Selfie)</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('teacher-journal.index') }}" class="nav-link {{ request()->routeIs('teacher-journal.*') ? 'active' : '' }}">
                        <i class="nav-icon fas fa-book-reader text-info"></i>
                        <p>Jadwal & Jurnal KBM</p>
                    </a>
                </li>
                
                {{-- B. MENU WALI KELAS (Hanya muncul jika guru punya kelas) --}}
                @php
                    $myClassroom = \App\Models\Classroom::where('teacher_id', auth()->id())->first();
                @endphp

                @if($myClassroom)
                <li class="nav-header">WALI KELAS ({{ $myClassroom->name }})</li>
                
                <li class="nav-item">
                    {{-- Link langsung ke Detail Kelas Saya --}}
                    <a href="{{ route('admin.classrooms.show', $myClassroom->id) }}" class="nav-link {{ request()->routeIs('admin.classrooms.show') ? 'active' : '' }}">
                        <i class="nav-icon fas fa-chalkboard text-primary"></i>
                        <p>Atur Kelas & Piket</p>
                    </a>
                </li>
                <li class="nav-item">
                    {{-- Link ke Data Siswa (Controller sudah otomatis filter) --}}
                    <a href="{{ route('admin.students.index') }}" class="nav-link {{ request()->routeIs('admin.students.index') ? 'active' : '' }}">
                        <i class="nav-icon fas fa-users text-primary"></i>
                        <p>Data Siswa</p>
                    </a>
                </li>
                <li class="nav-item">
                    {{-- Link ke Monitoring Absensi Gerbang (Controller sudah filter siswa only) --}}
                    <a href="{{ route('admin.gate.index', ['classroom_id' => $myClassroom->id]) }}" class="nav-link {{ request()->routeIs('admin.gate.index') ? 'active' : '' }}">
                        <i class="nav-icon fas fa-history text-primary"></i>
                        <p>Rekap Absensi Siswa</p>
                    </a>
                </li>
                @endif

                {{-- C. MENU UMUM --}}
                <li class="nav-header">LAINNYA</li>
                <li class="nav-item">
                    <a href="{{ route('teacher-permissions.my_index') }}" class="nav-link {{ request()->routeIs('teacher-permissions.*') ? 'active' : '' }}">
                        <i class="nav-icon fas fa-envelope-open-text"></i>
                        <p>Izin Saya</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('calendar.index') }}" class="nav-link {{ request()->routeIs('calendar.*') ? 'active' : '' }}">
                        <i class="nav-icon far fa-calendar-alt"></i>
                        <p>Kalender Pendidikan</p>
                    </a>
                </li>
                @endrole

                @role('siswa')
                <li class="nav-header">MENU SISWA</li>
                <li class="nav-item">
                    <a href="{{ route('permissions.create') }}" class="nav-link {{ request()->routeIs('permissions.create') ? 'active' : '' }}">
                        <i class="nav-icon fas fa-envelope-open-text text-warning"></i>
                        <p>Ajukan Izin</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('profile.edit') }}" class="nav-link {{ request()->routeIs('profile.edit') ? 'active' : '' }}">
                        <i class="nav-icon fas fa-user-cog"></i> <p>Profil Saya</p>
                    </a>
                </li>
                @endrole

            </ul>
        </nav>
    </div>
</aside>