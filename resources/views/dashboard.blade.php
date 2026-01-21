@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="row mb-4">
    <div class="col">
        <h2><i class="bi bi-speedometer2"></i> Dashboard</h2>
        <p class="text-muted">Selamat datang, {{ Auth::user()->name }}!</p>
    </div>
</div>

<div class="row mb-4">
    <div class="col-md-12">
        <div class="card">
            <div class="card-body">
                <h5 class="card-title">Role: 
                    <span class="badge bg-{{ Auth::user()->role === 'admin' ? 'primary' : 'success' }}">
                        {{ Auth::user()->role }}
                    </span>
                </h5>
                
                @if(Auth::user()->isAdmin())
                <p class="card-text">
                    <i class="bi bi-check-circle-fill text-success"></i> 
                    Anda memiliki akses penuh: CRUD peserta magang.
                </p>
                @else
                <p class="card-text">
                    <i class="bi bi-eye-fill text-info"></i> 
                    Anda hanya dapat melihat data peserta magang (read-only).
                </p>
                @endif
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-4 mb-3">
        <div class="card">
            <div class="card-body text-center">
                <i class="bi bi-people display-4 text-primary"></i>
                <h5 class="card-title mt-2">Peserta Magang</h5>
                <p class="card-text">Lihat semua peserta magang</p>
                <a href="{{ route('internships.index') }}" class="btn btn-primary">
                    <i class="bi bi-arrow-right"></i> Lihat Data
                </a>
            </div>
        </div>
    </div>
    
    @if(Auth::user()->isAdmin())
    <div class="col-md-4 mb-3">
        <div class="card">
            <div class="card-body text-center">
                <i class="bi bi-person-plus display-4 text-success"></i>
                <h5 class="card-title mt-2">Tambah Peserta</h5>
                <p class="card-text">Tambah peserta magang baru</p>
                <a href="{{ route('internships.create') }}" class="btn btn-success">
                    <i class="bi bi-plus-circle"></i> Tambah
                </a>
            </div>
        </div>
    </div>
    @endif
    
    <div class="col-md-4 mb-3">
        <div class="card">
            <div class="card-body text-center">
                <i class="bi bi-person display-4 text-info"></i>
                <h5 class="card-title mt-2">Profile</h5>
                <p class="card-text">Lihat profile Anda</p>
                <a href="{{ route('profile') }}" class="btn btn-info">
                    <i class="bi bi-person-circle"></i> Profile
                </a>
            </div>
        </div>
    </div>
</div>
@endsection