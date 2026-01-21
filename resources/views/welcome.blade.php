<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Sistem Magang</title>
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
</head>
<body>
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-body text-center p-5">
                        <!-- Logo/Header -->
                        <h1 class="mb-4">
                            <i class="bi bi-people-fill"></i>
                            Sistem Manajemen Magang
                        </h1>
                        
                        <!-- Description -->
                        <p class="lead mb-4">
                            Sistem untuk mengelola data peserta magang. 
                            Admin dapat menambahkan user dan data magang, 
                            User dapat melihat dan mengelola data sendiri.
                        </p>
                        
                        <!-- Features -->
                        <div class="row mb-5">
                            <div class="col-md-6 mb-3">
                                <div class="card h-100">
                                    <div class="card-body">
                                        <i class="bi bi-shield-check display-4 mb-3 text-primary"></i>
                                        <h4>Admin</h4>
                                        <p class="text-muted">• Buat akun user<br>• Kelola semua data<br>• Full akses CRUD</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <div class="card h-100">
                                    <div class="card-body">
                                        <i class="bi bi-person display-4 mb-3 text-success"></i>
                                        <h4>User</h4>
                                        <p class="text-muted">• Lihat data sendiri<br>• Edit profile<br>• Update data pribadi</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Action Button - HANYA LOGIN -->
                        <div class="d-grid gap-3 d-md-block">
                            <a href="{{ route('login') }}" class="btn btn-primary btn-lg">
                                <i class="bi bi-box-arrow-in-right"></i> Login ke Sistem
                            </a>
                        </div>
                        
                        <!-- Demo Accounts -->
                        <div class="mt-5 pt-4 border-top">
                            <h5>Akun Demo:</h5>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="card">
                                        <div class="card-body">
                                            <h6><i class="bi bi-shield-check text-primary"></i> Admin</h6>
                                            <p class="mb-1">Email: admin@example.com</p>
                                            <p class="mb-0">Password: password123</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="card">
                                        <div class="card-body">
                                            <h6><i class="bi bi-person text-success"></i> User</h6>
                                            <p class="mb-1">Email: user@example.com</p>
                                            <p class="mb-0">Password: password123</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <p class="text-muted mt-3 small">
                                <i class="bi bi-info-circle"></i> 
                                Fitur register tidak tersedia untuk umum. 
                                Hanya admin yang dapat membuat akun baru.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>