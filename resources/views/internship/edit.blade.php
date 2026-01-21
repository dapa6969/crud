@extends('layouts.app')

@section('title', 'Edit Data Peserta')

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h4 class="mb-0"><i class="bi bi-pencil"></i> Edit Data Peserta Magang</h4>
        <span class="badge bg-{{ $internship->status == 'active' ? 'success' : ($internship->status == 'completed' ? 'primary' : 'danger') }}">
            {{ ucfirst($internship->status) }}
        </span>
    </div>
    <div class="card-body">
        <!-- Current Photo Preview -->
        @if($internship->photo)
        <div class="row mb-4">
            <div class="col-md-12 text-center">
                <p class="mb-1">Foto saat ini:</p>
                <img src="{{ asset('storage/' . $internship->photo) }}" 
                     alt="{{ $internship->name }}" 
                     class="img-fluid rounded-circle" style="max-width: 150px;">
            </div>
        </div>
        @endif
        
        <!-- FORM EDIT UTAMA -->
        <form method="POST" action="{{ route('internships.update', $internship) }}" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            
            <!-- Hanya admin yang bisa pilih user -->
            @if(auth()->user()->isAdmin())
            <div class="row mb-4">
                <div class="col-md-12">
                    <div class="mb-3">
                        <label for="user_id" class="form-label">Pilih User</label>
                        <select class="form-control @error('user_id') is-invalid @enderror" 
                                id="user_id" name="user_id">
                            <option value="">-- Pilih User (Opsional) --</option>
                            @foreach($users as $user)
                            <option value="{{ $user->id }}" 
                                {{ (old('user_id', $internship->user_id) == $user->id) ? 'selected' : '' }}>
                                {{ $user->name }} ({{ $user->email }}) - {{ ucfirst($user->role) }}
                            </option>
                            @endforeach
                        </select>
                        @error('user_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <small class="text-muted">Kosongkan jika tidak ingin mengubah user</small>
                    </div>
                </div>
            </div>
            @endif
            
            <div class="row">
                <div class="col-md-6">
                    <!-- Data Personal -->
                    <h5 class="mb-3"><i class="bi bi-person"></i> Data Personal</h5>
                    
                    <div class="mb-3">
                        <label for="name" class="form-label">Nama Lengkap *</label>
                        <input type="text" class="form-control @error('name') is-invalid @enderror" 
                               id="name" name="name" value="{{ old('name', $internship->name) }}" required>
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="mb-3">
                        <label for="email" class="form-label">Email *</label>
                        <input type="email" class="form-control @error('email') is-invalid @enderror" 
                               id="email" name="email" value="{{ old('email', $internship->email) }}" required>
                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="mb-3">
                        <label for="phone" class="form-label">Telepon *</label>
                        <input type="text" class="form-control @error('phone') is-invalid @enderror" 
                               id="phone" name="phone" value="{{ old('phone', $internship->phone) }}" required>
                        @error('phone')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="mb-3">
                        <label for="photo" class="form-label">Ganti Foto Profil</label>
                        <input type="file" class="form-control @error('photo') is-invalid @enderror" 
                               id="photo" name="photo" accept="image/*">
                        <small class="text-muted">Kosongkan jika tidak ingin mengganti foto. Format: JPG/PNG, maks 2MB</small>
                        @error('photo')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="mb-3">
                        <label for="address" class="form-label">Alamat</label>
                        <textarea class="form-control @error('address') is-invalid @enderror" 
                                  id="address" name="address" rows="3">{{ old('address', $internship->address) }}</textarea>
                        @error('address')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                
                <div class="col-md-6">
                    <!-- Data Magang -->
                    <h5 class="mb-3"><i class="bi bi-briefcase"></i> Data Magang</h5>
                    
                    <div class="mb-3">
                        <label for="institution" class="form-label">Institusi/Universitas *</label>
                        <input type="text" class="form-control @error('institution') is-invalid @enderror" 
                               id="institution" name="institution" value="{{ old('institution', $internship->institution) }}" required>
                        @error('institution')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="mb-3">
                        <label for="department" class="form-label">Jurusan/Program Studi *</label>
                        <input type="text" class="form-control @error('department') is-invalid @enderror" 
                               id="department" name="department" value="{{ old('department', $internship->department) }}" required>
                        @error('department')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="start_date" class="form-label">Tanggal Mulai *</label>
                                <input type="date" class="form-control @error('start_date') is-invalid @enderror" 
                                       id="start_date" name="start_date" 
                                       value="{{ old('start_date', $internship->start_date->format('Y-m-d')) }}" required>
                                @error('start_date')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="end_date" class="form-label">Tanggal Selesai *</label>
                                <input type="date" class="form-control @error('end_date') is-invalid @enderror" 
                                       id="end_date" name="end_date" 
                                       value="{{ old('end_date', $internship->end_date->format('Y-m-d')) }}" required>
                                @error('end_date')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="status" class="form-label">Status Magang *</label>
                        <select class="form-control @error('status') is-invalid @enderror" 
                                id="status" name="status" required>
                            <option value="">-- Pilih Status --</option>
                            <option value="active" {{ old('status', $internship->status) == 'active' ? 'selected' : '' }}>Aktif</option>
                            <option value="completed" {{ old('status', $internship->status) == 'completed' ? 'selected' : '' }}>Selesai</option>
                            <option value="terminated" {{ old('status', $internship->status) == 'terminated' ? 'selected' : '' }}>Diberhentikan</option>
                        </select>
                        @error('status')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="mb-3">
                        <label for="notes" class="form-label">Catatan</label>
                        <textarea class="form-control @error('notes') is-invalid @enderror" 
                                  id="notes" name="notes" rows="3">{{ old('notes', $internship->notes) }}</textarea>
                        @error('notes')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>
            
            <!-- Sinkronisasi Note -->
            <div class="alert alert-info mt-3">
                <i class="bi bi-info-circle"></i>
                <strong>Informasi Sinkronisasi:</strong>
                <ul class="mb-0 mt-2">
                    <li>Data nama dan email akan otomatis diperbarui di akun user terkait</li>
                    @if(auth()->user()->isAdmin())
                    <li>Admin dapat mengubah semua data</li>
                    @else
                    <li>User hanya dapat mengedit data mereka sendiri</li>
                    @endif
                </ul>
            </div>
            
            <!-- Action Buttons untuk FORM EDIT -->
            <div class="mt-4 pt-3 border-top">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-save"></i> Update Data
                </button>
                <a href="{{ route('internships.show', $internship) }}" class="btn btn-info">
                    <i class="bi bi-eye"></i> Lihat Detail
                </a>
                <a href="{{ route('internships.index') }}" class="btn btn-secondary">
                    <i class="bi bi-x-circle"></i> Batal
                </a>
            </div>
        </form>
        <!-- END FORM EDIT UTAMA -->
        
        <!-- TOMBOL DELETE TERPISAH (hanya untuk admin) -->
        @if(auth()->user()->isAdmin())
        <div class="mt-4 pt-4 border-top">
            <div class="alert alert-warning">
                <h5><i class="bi bi-exclamation-triangle"></i> Hapus Data</h5>
                <p class="mb-2">Aksi ini akan menghapus data peserta secara permanen dan tidak dapat dikembalikan.</p>
                <form action="{{ route('internships.destroy', $internship) }}" 
                      method="POST" 
                      id="deleteForm"
                      onsubmit="return confirmDelete()">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">
                        <i class="bi bi-trash"></i> Hapus Data Peserta
                    </button>
                    <small class="text-muted ms-2">Pastikan data sudah tidak diperlukan lagi</small>
                </form>
            </div>
        </div>
        @endif
    </div>
</div>

<!-- JavaScript untuk validasi -->
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const startDate = document.getElementById('start_date');
        const endDate = document.getElementById('end_date');
        
        // Set tanggal minimum untuk end_date
        startDate.addEventListener('change', function() {
            if (this.value) {
                endDate.min = this.value;
            }
        });
        
        // Validasi phone
        const phoneInput = document.getElementById('phone');
        phoneInput.addEventListener('input', function() {
            this.value = this.value.replace(/[^0-9+\-\s()]/g, '');
        });
        
        // Set initial min date for end_date
        if (startDate.value) {
            endDate.min = startDate.value;
        }
    });
    
    // Confirm delete
    function confirmDelete() {
        return confirm('Yakin ingin menghapus data peserta ini? Aksi ini tidak dapat dibatalkan!');
    }
</script>
@endsection