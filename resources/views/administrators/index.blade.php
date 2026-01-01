@extends('layouts.app')
@section('title', 'Data Administrator')

@section('content')
<div class="row">
    <div class="col-12">
        
        <div class="card card-outline card-primary shadow-sm">
            <div class="card-header border-0">
                <h3 class="card-title font-weight-bold">
                    <i class="fas fa-users-cog mr-2 text-primary"></i> Daftar Pengguna Administrator
                </h3>
                <div class="card-tools">
                    <a href="{{ route('admin.administrators.create') }}" class="btn btn-primary btn-sm rounded-pill px-3 shadow-sm">
                        <i class="fas fa-user-plus mr-1"></i> Tambah Admin
                    </a>
                </div>
            </div>
            
            <div class="card-body">
                <table class="table table-hover table-striped datatable text-nowrap w-100">
                    <thead class="bg-light">
                        <tr>
                            <th class="text-center" width="5%">No</th>
                            <th class="text-center" width="50">Foto</th>
                            <th>Nama Lengkap</th>
                            <th>Username</th>
                            <th>Email</th>
                            <th class="text-center">Status</th>
                            <th class="text-center" width="10%">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($admins as $admin)
                        <tr>
                            <td class="text-center align-middle">{{ $loop->iteration }}</td>
                            
                            <td class="text-center align-middle">
                                @if($admin->avatar)
                                    <img src="{{ asset('storage/' . $admin->avatar) }}" class="img-circle elevation-1" style="width: 35px; height: 35px; object-fit: cover;">
                                @else
                                    <img src="https://ui-avatars.com/api/?name={{ urlencode($admin->name) }}" class="img-circle elevation-1" style="width: 35px; height: 35px;">
                                @endif
                            </td>

                            <td class="align-middle">
                                <span class="font-weight-bold text-dark">{{ $admin->name }}</span>
                                @if(auth()->id() == $admin->id)
                                    <span class="badge badge-info ml-2">Saya</span>
                                @endif
                            </td>

                            <td class="align-middle text-muted">{{ $admin->username }}</td>
                            <td class="align-middle text-muted">{{ $admin->email }}</td>
                            
                            <td class="text-center align-middle">
                                <span class="badge badge-{{ $admin->is_active ? 'success' : 'secondary' }} px-2">
                                    {{ $admin->is_active ? 'Aktif' : 'Nonaktif' }}
                                </span>
                            </td>
                            
                            <td class="text-center align-middle">
                                <a href="{{ route('admin.administrators.edit', $admin->id) }}" class="btn btn-warning btn-sm shadow-sm mr-1" title="Edit">
                                    <i class="fas fa-edit text-white"></i>
                                </a>
                                
                                {{-- Cegah Hapus Diri Sendiri --}}
                                @if(auth()->id() != $admin->id)
                                <form action="{{ route('admin.administrators.destroy', $admin->id) }}" method="POST" class="delete-form d-inline">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm shadow-sm" title="Hapus">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                                @else
                                <button class="btn btn-secondary btn-sm shadow-sm" disabled title="Tidak bisa hapus akun sendiri">
                                    <i class="fas fa-trash"></i>
                                </button>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection