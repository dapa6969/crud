@extends('layouts.app')

@section('title', 'Tambah Peserta Magang')

@section('content')
<div class="card">
    <div class="card-header">
        <h4 class="mb-0"><i class="bi bi-person-plus"></i> Tambah Peserta Magang</h4>
    </div>
    <div class="card-body">
        
        <!-- Tampilkan informasi jika ada user dibuat otomatis -->
        @if(session('auto_created_user'))
        <div class="alert alert-success alert-dismissible fade show">
            <h5><i class="bi bi-check-circle-fill"></i> User Berhasil Dibuat Otomatis!</h5>
            <div class="mt-3">
                <table class="table table-bordered bg-white">
                    <tr>
                        <th width="30%">Nama</th>
                        <td>{{ session('auto_created_user')['name'] }}</td>
                    </tr>
                    <tr>
                        <th>Email</th>
                        <td>{{ session('auto_created_user')['email'] }}</td>
                    </tr>
                    <tr class="table-warning">
                        <th>Password</th>
                        <td>
                            <strong>{{ session('auto_created_user')['password'] }}</strong>
                            <button type="button" class="btn btn-sm btn-outline-secondary ms-2" 
                                    onclick="copyToClipboard('{{ session('auto_created_user')['password'] }}')">
                                <i class="bi bi-clipboard"></i> Copy
                            </button>
                        </td>
                    </tr>
                    <tr>
                        <th>Role</th>
                        <td><span class="badge bg-success">User</span></td>
                    </tr>
                </table>
                <div class="alert alert-warning mt-2">
                    <i class="bi bi-exclamation-triangle"></i>
                    <strong>Catatan Penting:</strong>
                    <ul class="mb-0 mt-2">
                        <li>Simpan informasi password di atas</li>
                        <li>Password tidak dapat dilihat kembali setelah halaman ini</li>
                        <li>Berikan informasi login ke user: Email dan Password</li>
                        <li>User dapat login dan melihat data magang mereka</li>
                    </ul>
                </div>
            </div>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        @endif
        
        <form method="POST" action="{{ route('internships.store') }}" enctype="multipart/form-data">
            @csrf
            
            <div class="row mb-4">
                <div class="col-md-12">
                    <div class="mb-3">
                        <label for="user_id" class="form-label">Pilih User</label>
                        <select class="form-control @error('user_id') is-invalid @enderror" 
                                id="user_id" name="user_id">
                            <option value="">-- Pilih User yang Sudah Ada --</option>
                            @foreach($users as $user)
                            <option value="{{ $user->id }}" {{ old('user_id') == $user->id ? 'selected' : '' }}>
                                {{ $user->name }} ({{ $user->email }}) - {{ ucfirst($user->role) }}
                            </option>
                            @endforeach
                        </select>
                        @error('user_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <small class="text-muted">Pilih user yang sudah ada untuk dikaitkan dengan data magang ini (Opsional)</small>
                    </div>
                </div>
            </div>
            
            <!-- Opsi Auto Create User -->
            <div class="card mb-4">
                <div class="card-header">
                    <h6 class="mb-0"><i class="bi bi-person-plus"></i> Opsi Buat Akun User Baru</h6>
                </div>
                <div class="card-body">
                    <div class="form-check mb-3">
                        <input class="form-check-input" type="checkbox" 
                               id="auto_create_user" name="auto_create_user" value="1"
                               {{ old('auto_create_user') ? 'checked' : '' }}>
                        <label class="form-check-label" for="auto_create_user">
                            <strong>Buat akun user otomatis dari data ini</strong>
                        </label>
                        <p class="text-muted small mt-1">
                            Jika dicentang, sistem akan membuat akun user baru dengan email dan nama yang sama.
                            Password akan digenerate otomatis dan ditampilkan setelah data disimpan.
                        </p>
                    </div>
                    
                    <div class="alert alert-info" id="autoCreateInfo" style="display: none;">
                        <i class="bi bi-info-circle"></i>
                        <strong>Informasi:</strong>
                        <ul class="mb-0 mt-2">
                            <li>Akun user akan dibuat dengan role "User"</li>
                            <li>Password akan digenerate otomatis (12 karakter acak)</li>
                            <li>Password akan ditampilkan setelah data disimpan</li>
                            <li>Berikan informasi login ke user: Email dan Password</li>
                        </ul>
                    </div>
                </div>
            </div>
            
            <div class="row">
                <div class="col-md-6">
                    <!-- Data Personal -->
                    <h5 class="mb-3"><i class="bi bi-person"></i> Data Personal</h5>
                    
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
                    
                    <div class="mb-3">
                        <label for="phone" class="form-label">Telepon *</label>
                        <input type="text" class="form-control @error('phone') is-invalid @enderror" 
                               id="phone" name="phone" value="{{ old('phone') }}" required
                               placeholder="Contoh: 081234567890">
                        @error('phone')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="mb-3">
                        <label for="photo" class="form-label">Foto Profil (Opsional)</label>
                        <input type="file" class="form-control @error('photo') is-invalid @enderror" 
                               id="photo" name="photo" accept="image/*">
                        <small class="text-muted">Format: JPG/PNG, maksimal 2MB</small>
                        @error('photo')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="mb-3">
                        <label for="address" class="form-label">Alamat (Opsional)</label>
                        <textarea class="form-control @error('address') is-invalid @enderror" 
                                  id="address" name="address" rows="3">{{ old('address') }}</textarea>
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
                               id="institution" name="institution" value="{{ old('institution') }}" required>
                        @error('institution')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="mb-3">
                        <label for="department" class="form-label">Jurusan/Program Studi *</label>
                        <input type="text" class="form-control @error('department') is-invalid @enderror" 
                               id="department" name="department" value="{{ old('department') }}" required>
                        @error('department')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="start_date" class="form-label">Tanggal Mulai *</label>
                                <input type="date" class="form-control @error('start_date') is-invalid @enderror" 
                                       id="start_date" name="start_date" value="{{ old('start_date') }}" required>
                                @error('start_date')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="end_date" class="form-label">Tanggal Selesai *</label>
                                <input type="date" class="form-control @error('end_date') is-invalid @enderror" 
                                       id="end_date" name="end_date" value="{{ old('end_date') }}" required>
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
                            <option value="active" {{ old('status') == 'active' ? 'selected' : '' }}>Aktif</option>
                            <option value="completed" {{ old('status') == 'completed' ? 'selected' : '' }}>Selesai</option>
                            <option value="terminated" {{ old('status') == 'terminated' ? 'selected' : '' }}>Diberhentikan</option>
                        </select>
                        @error('status')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="mb-3">
                        <label for="notes" class="form-label">Catatan (Opsional)</label>
                        <textarea class="form-control @error('notes') is-invalid @enderror" 
                                  id="notes" name="notes" rows="3">{{ old('notes') }}</textarea>
                        @error('notes')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>
            
            <!-- Validasi Notes -->
            <div class="alert alert-info mt-3">
                <i class="bi bi-info-circle"></i>
                <strong>Perhatian:</strong>
                <ul class="mb-0 mt-2">
                    <li>Data yang dimasukkan akan otomatis sinkron dengan data user (jika dipilih)</li>
                    <li>Email harus unik dan belum terdaftar di data magang lainnya</li>
                    <li>Tanggal selesai harus setelah tanggal mulai</li>
                    <li>User dapat login dan melihat data ini di akun mereka</li>
                </ul>
            </div>
            
            <!-- Action Buttons -->
            <div class="mt-4 pt-3 border-top">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-save"></i> Simpan Data
                </button>
                <a href="{{ route('internships.index') }}" class="btn btn-secondary">
                    <i class="bi bi-x-circle"></i> Batal
                </a>
            </div>
        </form>
    </div>
</div>

<!-- JavaScript -->
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const startDate = document.getElementById('start_date');
        const endDate = document.getElementById('end_date');
        const userSelect = document.getElementById('user_id');
        const autoCreateCheckbox = document.getElementById('auto_create_user');
        const autoCreateInfo = document.getElementById('autoCreateInfo');
        
        // Set tanggal default
        const today = new Date().toISOString().split('T')[0];
        if (!startDate.value) startDate.value = today;
        
        // Set tanggal minimum untuk end_date
        startDate.addEventListener('change', function() {
            if (this.value) {
                endDate.min = this.value;
                if (endDate.value && endDate.value < this.value) {
                    endDate.value = '';
                }
            }
        });
        
        // Toggle info auto create user
        autoCreateCheckbox.addEventListener('change', function() {
            if (this.checked) {
                userSelect.disabled = true;
                userSelect.value = '';
                autoCreateInfo.style.display = 'block';
            } else {
                userSelect.disabled = false;
                autoCreateInfo.style.display = 'none';
            }
        });
        
        // Jika user dipilih, nonaktifkan auto create
        userSelect.addEventListener('change', function() {
            if (this.value) {
                autoCreateCheckbox.checked = false;
                autoCreateInfo.style.display = 'none';
            }
        });
        
        // Set initial state
        if (autoCreateCheckbox.checked) {
            userSelect.disabled = true;
            autoCreateInfo.style.display = 'block';
        }
        
        // Validasi form sebelum submit
        document.querySelector('form').addEventListener('submit', function(e) {
            const phone = document.getElementById('phone').value;
            const phoneRegex = /^[0-9+\-\s()]{10,20}$/;
            
            if (!phoneRegex.test(phone)) {
                alert('Format nomor telepon tidak valid. Gunakan 10-20 digit angka, boleh pakai +, -, (, ) atau spasi.');
                e.preventDefault();
                return false;
            }
            
            if (startDate.value && endDate.value) {
                const start = new Date(startDate.value);
                const end = new Date(endDate.value);
                
                if (end <= start) {
                    alert('Tanggal selesai harus setelah tanggal mulai.');
                    e.preventDefault();
                    return false;
                }
            }
            
            return true;
        });
        
        // Format phone input
        const phoneInput = document.getElementById('phone');
        phoneInput.addEventListener('input', function() {
            this.value = this.value.replace(/[^0-9+\-\s()]/g, '');
        });
        
        // Copy to clipboard
        window.copyToClipboard = function(text) {
            navigator.clipboard.writeText(text).then(() => {
                alert('Password copied to clipboard!');
            });
        };
    });
</script>
@endsection