@extends('layouts.app')

@section('title', 'Tambah User')

@section('content')
<div class="card">
    <div class="card-header">
        <h4 class="mb-0"><i class="bi bi-person-plus"></i> Tambah User</h4>
    </div>
    <div class="card-body">
        
        <!-- Tampilkan informasi user yang baru dibuat -->
        @if(session('created_user'))
        <div class="alert alert-success alert-dismissible fade show">
            <h5><i class="bi bi-check-circle-fill"></i> User Berhasil Dibuat!</h5>
            <div class="mt-3">
                <table class="table table-bordered bg-white">
                    <tr>
                        <th width="30%">Nama</th>
                        <td>{{ session('created_user')['name'] }}</td>
                    </tr>
                    <tr>
                        <th>Email</th>
                        <td>{{ session('created_user')['email'] }}</td>
                    </tr>
                    <tr class="table-warning">
                        <th>Password</th>
                        <td>
                            <strong>{{ session('created_user')['password'] }}</strong>
                            <button type="button" class="btn btn-sm btn-outline-secondary ms-2" 
                                    onclick="copyToClipboard('{{ session('created_user')['password'] }}')">
                                <i class="bi bi-clipboard"></i> Copy
                            </button>
                        </td>
                    </tr>
                    <tr>
                        <th>Role</th>
                        <td>
                            @if(session('created_user')['role'] === 'admin')
                            <span class="badge bg-primary">Admin</span>
                            @else
                            <span class="badge bg-success">User</span>
                            @endif
                        </td>
                    </tr>
                </table>
                <div class="alert alert-warning mt-2">
                    <i class="bi bi-exclamation-triangle"></i>
                    <strong>Catatan Penting:</strong>
                    <ul class="mb-0 mt-2">
                        <li>Simpan informasi password di atas</li>
                        <li>Password tidak dapat dilihat kembali setelah halaman ini</li>
                        <li>Berikan informasi login ke user: Email dan Password</li>
                        <li>User dapat mengganti password setelah login</li>
                    </ul>
                </div>
            </div>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        @endif
        
        <form method="POST" action="{{ route('users.store') }}">
            @csrf
            
            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="name" class="form-label">Nama Lengkap *</label>
                        <input type="text" class="form-control @error('name') is-invalid @enderror" 
                               id="name" name="name" value="{{ old('name') }}" required>
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="mb-3">
                        <label for="email" class="form-label">Email *</label>
                        <input type="email" class="form-control @error('email') is-invalid @enderror" 
                               id="email" name="email" value="{{ old('email') }}" required>
                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="password" class="form-label">Password *</label>
                        <input type="password" class="form-control @error('password') is-invalid @enderror" 
                               id="password" name="password" required 
                               placeholder="Masukkan password untuk user">
                        <small class="text-muted">Minimal 8 karakter</small>
                        @error('password')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="mb-3">
                        <label for="password_confirmation" class="form-label">Konfirmasi Password *</label>
                        <input type="password" class="form-control" 
                               id="password_confirmation" name="password_confirmation" required
                               placeholder="Ulangi password">
                    </div>
                    
                    <div class="mb-3">
                        <label for="role" class="form-label">Role *</label>
                        <select class="form-control @error('role') is-invalid @enderror" 
                                id="role" name="role" required>
                            <option value="">Pilih Role</option>
                            <option value="admin" {{ old('role') == 'admin' ? 'selected' : '' }}>Admin</option>
                            <option value="user" {{ old('role') == 'user' ? 'selected' : '' }}>User</option>
                        </select>
                        @error('role')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>
            
            <!-- Password Generator -->
            <div class="card mb-4">
                <div class="card-header">
                    <h6 class="mb-0"><i class="bi bi-key"></i> Generator Password</h6>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-8">
                            <div class="input-group">
                                <input type="text" class="form-control" id="generated_password" 
                                       placeholder="Password yang dihasilkan" readonly>
                                <button type="button" class="btn btn-outline-secondary" 
                                        onclick="generatePassword()">
                                    <i class="bi bi-arrow-clockwise"></i> Generate
                                </button>
                                <button type="button" class="btn btn-outline-primary" 
                                        onclick="useGeneratedPassword()">
                                    <i class="bi bi-check-circle"></i> Gunakan
                                </button>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="show_password">
                                <label class="form-check-label" for="show_password">
                                    Tampilkan Password
                                </label>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="alert alert-info">
                <i class="bi bi-info-circle"></i>
                <strong>Informasi:</strong>
                <ul class="mb-0 mt-2">
                    <li>Password akan ditampilkan setelah user berhasil dibuat</li>
                    <li>Simpan password dengan aman untuk diberikan ke user</li>
                    <li>User dapat login dengan email dan password ini</li>
                    <li>User dapat mengganti password di menu profile setelah login</li>
                </ul>
            </div>
            
            <div class="mt-4">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-save"></i> Buat User
                </button>
                <a href="{{ route('users.index') }}" class="btn btn-secondary">
                    <i class="bi bi-x-circle"></i> Batal
                </a>
            </div>
        </form>
    </div>
</div>

<!-- JavaScript -->
<script>
    // Generate random password
    function generatePassword() {
        const chars = 'ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz0123456789!@#$%^&*';
        let password = '';
        for (let i = 0; i < 12; i++) {
            password += chars.charAt(Math.floor(Math.random() * chars.length));
        }
        document.getElementById('generated_password').value = password;
    }
    
    // Use generated password
    function useGeneratedPassword() {
        const generated = document.getElementById('generated_password').value;
        if (generated) {
            document.getElementById('password').value = generated;
            document.getElementById('password_confirmation').value = generated;
        }
    }
    
    // Toggle show password
    document.getElementById('show_password').addEventListener('change', function() {
        const passwordField = document.getElementById('password');
        const confirmField = document.getElementById('password_confirmation');
        const type = this.checked ? 'text' : 'password';
        passwordField.type = type;
        confirmField.type = type;
    });
    
    // Copy to clipboard
    function copyToClipboard(text) {
        navigator.clipboard.writeText(text).then(() => {
            alert('Password copied to clipboard!');
        });
    }
    
    // Auto-generate on page load
    window.onload = function() {
        generatePassword();
    };
</script>
@endsection