@extends('layouts.app')

@section('title', 'Detail Peserta')

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h4 class="mb-0"><i class="bi bi-person-badge"></i> Detail Peserta Magang</h4>
        <div>
            @if(auth()->user()->isAdmin())
            <a href="{{ route('internships.edit', $internship) }}" class="btn btn-warning btn-sm">
                <i class="bi bi-pencil"></i> Edit
            </a>
            @endif
            <a href="{{ route('internships.index') }}" class="btn btn-secondary btn-sm">
                <i class="bi bi-arrow-left"></i> Kembali
            </a>
        </div>
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-md-4 text-center">
                @if($internship->photo)
                <img src="{{ asset('storage/' . $internship->photo) }}" 
                     alt="{{ $internship->name }}" 
                     class="img-fluid rounded-circle mb-3" style="max-width: 200px;">
                @else
                <div class="bg-secondary rounded-circle d-flex align-items-center justify-content-center mx-auto mb-3" 
                     style="width:200px;height:200px;">
                    <i class="bi bi-person text-white" style="font-size: 5rem;"></i>
                </div>
                @endif
                
                <h3>{{ $internship->name }}</h3>
                <p class="text-muted">{{ $internship->email }}</p>
                
                @if($internship->status == 'active')
                <span class="badge bg-success fs-6">Aktif</span>
                @elseif($internship->status == 'completed')
                <span class="badge bg-primary fs-6">Selesai</span>
                @else
                <span class="badge bg-danger fs-6">Diberhentikan</span>
                @endif
            </div>
            
            <div class="col-md-8">
                <table class="table table-bordered">
                    <tr>
                        <th width="30%">Telepon</th>
                        <td>{{ $internship->phone }}</td>
                    </tr>
                    <tr>
                        <th>Institusi</th>
                        <td>{{ $internship->institution }}</td>
                    </tr>
                    <tr>
                        <th>Jurusan</th>
                        <td>{{ $internship->department }}</td>
                    </tr>
                    <tr>
                        <th>Periode Magang</th>
                        <td>
                            {{ $internship->start_date->format('d F Y') }} 
                            s/d 
                            {{ $internship->end_date->format('d F Y') }}
                            <br>
                            <small class="text-muted">
                                ({{ \Carbon\Carbon::parse($internship->start_date)->diffInMonths($internship->end_date) }} bulan)
                            </small>
                        </td>
                    </tr>
                    <tr>
                        <th>Alamat</th>
                        <td>{{ $internship->address ?? '-' }}</td>
                    </tr>
                    <tr>
                        <th>Catatan</th>
                        <td>{{ $internship->notes ?? '-' }}</td>
                    </tr>
                    <tr>
                        <th>Tanggal Input</th>
                        <td>{{ $internship->created_at->format('d/m/Y H:i') }}</td>
                    </tr>
                </table>
                
                @if(auth()->user()->isAdmin())
                <div class="mt-4">
                    <form action="{{ route('internships.destroy', $internship) }}" 
                          method="POST" class="d-inline"
                          onsubmit="return confirm('Hapus peserta ini?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger">
                            <i class="bi bi-trash"></i> Hapus
                        </button>
                    </form>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>

@if(auth()->user()->isAdmin() && !$internship->user_id)
<div class="alert alert-warning">
    <i class="bi bi-exclamation-triangle"></i>
    <strong>Belum ada akun user untuk peserta ini.</strong>
    <form action="{{ route('internships.create-user', $internship) }}" 
          method="POST" class="d-inline mt-2">
        @csrf
        <button type="submit" class="btn btn-sm btn-success">
            <i class="bi bi-person-plus"></i> Buat Akun User dari Data Ini
        </button>
    </form>
</div>
@endif

<!-- Tampilkan info user baru jika ada -->
@if(session('new_user_password'))
<div class="alert alert-success">
    <h5><i class="bi bi-check-circle-fill"></i> Akun User Berhasil Dibuat!</h5>
    <table class="table table-bordered bg-white mt-2">
        <tr>
            <th width="30%">Email</th>
            <td>{{ session('new_user_email') }}</td>
        </tr>
        <tr class="table-warning">
            <th>Password</th>
            <td>
                <strong>{{ session('new_user_password') }}</strong>
                <button type="button" class="btn btn-sm btn-outline-secondary ms-2" 
                        onclick="copyToClipboard('{{ session('new_user_password') }}')">
                    <i class="bi bi-clipboard"></i> Copy
                </button>
            </td>
        </tr>
    </table>
    <div class="alert alert-warning mt-2">
        <i class="bi bi-exclamation-triangle"></i>
        <strong>Catatan Penting:</strong>
        <ul class="mb-0 mt-2">
            <li>Simpan informasi password di atas</li>
            <li>Password tidak dapat dilihat kembali setelah halaman ini</li>
            <li>Berikan informasi login ke user</li>
            <li>User dapat login dengan email dan password di atas</li>
        </ul>
    </div>
</div>
@endif
@endsection