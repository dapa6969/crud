@extends('layouts.app')

@section('title', 'Data Peserta Magang')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2><i class="bi bi-people"></i> Data Peserta Magang</h2>
    
    @if(auth()->user()->isAdmin())
    <a href="{{ route('internships.create') }}" class="btn btn-success">
        <i class="bi bi-person-plus"></i> Tambah Peserta
    </a>
    @endif
</div>

@if($internships->count() > 0)
<div class="table-responsive">
    <table class="table table-bordered table-hover">
        <thead class="table-light">
            <tr>
                <th>No</th>
                <th>Foto</th>
                <th>Nama</th>
                <th>Institusi</th>
                <th>Periode</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($internships as $key => $internship)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>
                    @if($internship->photo)
                    <img src="{{ asset('storage/' . $internship->photo) }}" 
                         alt="{{ $internship->name }}" 
                         width="50" height="50" class="rounded-circle">
                    @else
                    <div class="rounded-circle bg-secondary d-flex align-items-center justify-content-center" 
                         style="width:50px;height:50px;">
                        <i class="bi bi-person text-white"></i>
                    </div>
                    @endif
                </td>
                <td>
                    <strong>{{ $internship->name }}</strong><br>
                    <small class="text-muted">{{ $internship->email }}</small>
                </td>
                <td>
                    {{ $internship->institution }}<br>
                    <small class="text-muted">{{ $internship->department }}</small>
                </td>
                <td>
                    {{ $internship->start_date->format('d/m/Y') }}<br>
                    <small>s/d {{ $internship->end_date->format('d/m/Y') }}</small>
                </td>
                <td>
                    @if($internship->status == 'active')
                    <span class="badge bg-success">Aktif</span>
                    @elseif($internship->status == 'completed')
                    <span class="badge bg-primary">Selesai</span>
                    @else
                    <span class="badge bg-danger">Diberhentikan</span>
                    @endif
                </td>
                <td>
                    <a href="{{ route('internships.show', $internship) }}" 
                       class="btn btn-sm btn-info">
                        <i class="bi bi-eye"></i>
                    </a>
                    
                    @if(auth()->user()->isAdmin())
                    <a href="{{ route('internships.edit', $internship) }}" 
                       class="btn btn-sm btn-warning">
                        <i class="bi bi-pencil"></i>
                    </a>
                    
                    <form action="{{ route('internships.destroy', $internship) }}" 
                          method="POST" class="d-inline"
                          onsubmit="return confirm('Hapus peserta ini?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-danger">
                            <i class="bi bi-trash"></i>
                        </button>
                    </form>
                    @endif
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>

<div class="mt-3">
    {{ $internships->links() }}
</div>
@else
<div class="alert alert-info">
    <i class="bi bi-info-circle"></i> Belum ada data peserta magang.
    
    @if(auth()->user()->isAdmin())
    <a href="{{ route('internships.create') }}" class="alert-link">Tambah peserta pertama</a>
    @endif
</div>
@endif

<div class="mt-3">
    <a href="{{ route('dashboard') }}" class="btn btn-secondary">
        <i class="bi bi-arrow-left"></i> Kembali ke Dashboard
    </a>
</div>
@endsection