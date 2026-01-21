@extends('layouts.app')

@section('title', 'Manajemen User')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2><i class="bi bi-people"></i> Manajemen User</h2>
    <a href="{{ route('users.create') }}" class="btn btn-success">
        <i class="bi bi-person-plus"></i> Tambah User
    </a>
</div>

@if(session('success'))
<div class="alert alert-success alert-dismissible fade show">
    <i class="bi bi-check-circle-fill"></i> {{ session('success') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
@endif

@if(session('error'))
<div class="alert alert-danger alert-dismissible fade show">
    <i class="bi bi-exclamation-triangle-fill"></i> {{ session('error') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
@endif

@if($users->count() > 0)
<div class="table-responsive">
    <table class="table table-bordered table-hover">
        <thead class="table-light">
            <tr>
                <th>No</th>
                <th>Nama</th>
                <th>Email</th>
                <th>Role</th>
                <th>Tanggal Daftar</th>
                <th>Status Data</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($users as $key => $user)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $user->name }}</td>
                <td>{{ $user->email }}</td>
                <td>
                    @if($user->role === 'admin')
                    <span class="badge bg-primary">Admin</span>
                    @else
                    <span class="badge bg-success">User</span>
                    @endif
                </td>
                <td>{{ $user->created_at->format('d/m/Y') }}</td>
                <td>
                    @php
                        $hasInternship = \App\Models\Internship::where('email', $user->email)->exists();
                    @endphp
                    @if($hasInternship)
                    <span class="badge bg-info">Data Magang Ada</span>
                    @else
                    <span class="badge bg-warning">Belum Ada Data</span>
                    @endif
                </td>
                <td>
                    <a href="{{ route('users.edit', $user) }}" class="btn btn-sm btn-warning" title="Edit">
                        <i class="bi bi-pencil"></i>
                    </a>
                    
                    @if($user->id !== auth()->id())
                    <form action="{{ route('users.destroy', $user) }}" 
                          method="POST" class="d-inline"
                          onsubmit="return confirm('Hapus user {{ $user->name }}?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-danger" title="Hapus">
                            <i class="bi bi-trash"></i>
                        </button>
                    </form>
                    @endif
                    
                    <!-- Link ke data magang jika ada -->
                    @if($hasInternship)
                    @php
                        $internship = \App\Models\Internship::where('email', $user->email)->first();
                    @endphp
                    <a href="{{ route('internships.show', $internship) }}" class="btn btn-sm btn-info" title="Lihat Data Magang">
                        <i class="bi bi-eye"></i>
                    </a>
                    @endif
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>

<div class="mt-3">
    {{ $users->links() }}
</div>
@else
<div class="alert alert-info">
    <i class="bi bi-info-circle"></i> Belum ada user.
</div>
@endif

<!-- Informasi Penting -->
<div class="card mt-4">
    <div class="card-header bg-info text-white">
        <h5 class="mb-0"><i class="bi bi-key"></i> Informasi Login User</h5>
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-md-6">
                <h6><i class="bi bi-check-circle text-success"></i> Cara Login User:</h6>
                <ol class="mb-3">
                    <li>User login dengan email dan password yang dibuat admin</li>
                    <li>Password ditampilkan saat admin membuat/update user</li>
                    <li>Berikan informasi login ke user dengan aman</li>
                    <li>User dapat ganti password di menu profile setelah login</li>
                </ol>
            </div>
            <div class="col-md-6">
                <h6><i class="bi bi-exclamation-triangle text-warning"></i> Keamanan:</h6>
                <ul class="mb-0">
                    <li>Simpan password dengan aman</li>
                    <li>Password tidak dapat dilihat kembali setelah ditampilkan</li>
                    <li>Reset password jika user lupa password</li>
                    <li>Gunakan password yang kuat</li>
                </ul>
            </div>
        </div>
    </div>
</div>

<div class="mt-3">
    <a href="{{ route('dashboard') }}" class="btn btn-secondary">
        <i class="bi bi-arrow-left"></i> Kembali ke Dashboard
    </a>
</div>
@endsection