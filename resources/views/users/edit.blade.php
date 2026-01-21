@extends('layouts.app')

@section('title', 'Edit User')

@section('content')
<div class="card">
    <div class="card-header">
        <h4 class="mb-0"><i class="bi bi-pencil"></i> Edit User</h4>
    </div>
    <div class="card-body">
        
        <!-- Tampilkan password baru jika diupdate -->
        @if(session('updated_password'))
        <div class="alert alert-success alert-dismissible fade show">
            <h5><i class="bi bi-check-circle-fill"></i> Password Berhasil Diperbarui!</h5>
            <div class="mt-3">
                <table class="table table-bordered bg-white">
                    <tr>
                        <th width="30%">Nama User</th>
                        <td>{{ session('updated_password')['name'] }}</td>
                    </tr>
                    <tr class="table-warning">
                        <th>Password Baru</th>
                        <td>
                            <strong>{{ session('updated_password')['password'] }}</strong>
                            <button type="button" class="btn btn-sm btn-outline-secondary ms-2" 
                                    onclick="copyToClipboard('{{ session('updated_password')['password'] }}')">
                                <i class="bi bi-clipboard"></i> Copy
                            </button>
                        </td>
                    </tr>
                </table>
                <div class="alert alert-warning mt-2">
                    <i class="bi bi-exclamation-triangle"></i>
                    <strong>Informasi Penting:</strong>
                    <ul class="mb-0 mt-2">
                        <li>Berikan password baru ini ke user</li>
                        <li>Password tidak dapat dilihat kembali setelah halaman ini</li>
                        <li>User dapat login dengan password baru ini</li>
                    </ul>
                </div>
            </div>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        @endif
        
        <form method="POST" action="{{ route('users.update', $user) }}">
            @csrf
            @method('PUT')
            
            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="name" class="form-label">Nama Lengkap *</label>
                        <input type="text" class="form-control @error('name') is-invalid @enderror" 
                               id="name" name="name" value="{{ old('name', $user->name) }}" required>
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="mb-3">
                        <label for="email" class="form-label">Email *</label>
                        <input type="email" class="form-control @error('email') is-invalid @enderror" 
                               id="email" name="email" value="{{ old('email', $user->email) }}" required>
                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="password" class="form-label">Password Baru (Opsional)</label>
                        <input type="password" class="form-control @error('password') is-invalid @enderror" 
                               id="password" name="password" 
                               placeholder="Kosongkan jika tidak ingin mengganti">
                        <small class="text-muted">Minimal 8 karakter. Isi untuk mengganti password.</small>
                        @error('password')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="mb-3">
                        <label for="password_confirmation" class="form-label">Konfirmasi Password Baru</label>
                        <input type="password" class="form-control" 
                               id="password_confirmation" name="password_confirmation"
                               placeholder="Ulangi password baru">
                    </div>
                    
                    <div class="mb-3">
                        <label for="role" class="form-label">Role *</label>
                        <select class="form-control @error('role') is-invalid @enderror" 
                                id="role" name="role" required>
                            <option value="">Pilih Role</option>
                            <option value="admin" {{ old('role', $user->role) == 'admin' ? 'selected' : '' }}>Admin</option>
                            <option value="user" {{ old('role', $user->role) == 'user' ? 'selected' : '' }}>User</option>
                        </select>
                        @error('role')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>
            
            <!-- Current User Info -->
            <div class="card mb-4">
                <div class="card-header">
                    <h6 class="mb-0"><i class="bi bi-info-circle"></i> Informasi User Saat Ini</h6>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-4">
                            <p class="mb-1"><strong>Tanggal Daftar:</strong></p>
                            <p>{{ $user->created_at->format('d/m/Y H:i') }}</p>
                        </div>
                        <div class="col-md-4">
                            <p class="mb-1"><strong>Terakhir Update:</strong></p>
                            <p>{{ $user->updated_at->format('d/m/Y H:i') }}</p>
                        </div>
                        <div class="col-md-4">
                            <p class="mb-1"><strong>Role Saat Ini:</strong></p>
                            <p>
                                @if($user->role === 'admin')
                                <span class="badge bg-primary">Admin</span>
                                @else
                                <span class="badge bg-success">User</span>
                                @endif
                            </p>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="alert alert-info">
                <i class="bi bi-info-circle"></i>
                <strong>Catatan:</strong>
                <ul class="mb-0 mt-2">
                    <li>Jika mengganti password, password baru akan ditampilkan setelah update</li>
                    <li>Berikan password baru ke user jika diubah</li>
                    <li>User dapat login dengan email dan password terbaru</li>
                </ul>
            </div>
            
            <div class="mt-4">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-save"></i> Update User
                </button>
                <a href="{{ route('users.index') }}" class="btn btn-secondary">
                    <i class="bi bi-x-circle"></i> Batal
                </a>
                
                <!-- Delete Button -->
                @if($user->id !== auth()->id())
                <form action="{{ route('users.destroy', $user) }}" 
                      method="POST" class="d-inline"
                      onsubmit="return confirm('Hapus user ini?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">
                        <i class="bi bi-trash"></i> Hapus
                    </button>
                </form>
                @endif
            </div>
        </form>
    </div>
</div>

<!-- JavaScript -->
<script>
    // Toggle show password
    document.getElementById('show_password')?.addEventListener('change', function() {
        const passwordField = document.getElementById('password');
        const confirmField = document.getElementById('password_confirmation');
        if (passwordField && confirmField) {
            const type = this.checked ? 'text' : 'password';
            passwordField.type = type;
            confirmField.type = type;
        }
    });
    
    // Copy to clipboard
    function copyToClipboard(text) {
        navigator.clipboard.writeText(text).then(() => {
            alert('Password copied to clipboard!');
        });
    }
</script>
@endsection