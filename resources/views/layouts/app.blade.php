<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Manajemen Portofolio AI</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        body { background-color: #f4f6f9; font-family: 'Segoe UI', system-ui, sans-serif; }
        .navbar-brand { font-weight: 700; letter-spacing: 0.5px; }
        .card { border-radius: 10px; border: none; box-shadow: 0 4px 6px rgba(0,0,0,0.05); }
        .table-hover tbody tr:hover { background-color: #f8f9fa; transition: 0.2s; }
    </style>
</head>
<body>

    <!-- Navbar Global -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4 shadow-sm" style="background: rgba(255, 255, 255, 0.4) !important; backdrop-filter: blur(15px); border-bottom: 1px solid rgba(255, 255, 255, 0.6);">
        <div class="container">
            <a class="navbar-brand" href="{{ route('portfolio.index') }}" style="color: #4758b8 !important; font-weight: 800;">
                <i class="bi bi-cpu text-primary me-2"></i>AI Portofolio
            </a>
            
            <div class="d-flex align-items-center gap-2">
                @auth
                    <!-- Jika Admin Sudah Login -->
                    <span class="text-primary fw-bold me-3 d-none d-md-block"><i class="bi bi-person-circle me-1"></i> Admin</span>
                    <a href="{{ route('portfolio.manage') }}" class="btn btn-primary btn-sm fw-bold rounded-pill px-3 shadow-sm">
                        <i class="bi bi-speedometer2 me-1"></i> Dashboard
                    </a>
                    <form action="{{ route('logout') }}" method="POST" class="m-0">
                        @csrf
                        <button type="submit" class="btn btn-outline-danger btn-sm fw-bold rounded-pill px-3 shadow-sm">
                            <i class="bi bi-box-arrow-right"></i> Logout
                        </button>
                    </form>
                @endauth

                @guest
                    <!-- Jika Pengunjung Biasa -->
                    <a href="{{ route('login') }}" class="btn btn-outline-primary btn-sm fw-bold rounded-pill px-3 shadow-sm" style="border-color: #4758b8; color: #4758b8;">
                        <i class="bi bi-shield-lock me-1"></i> Login Admin
                    </a>
                @endguest
            </div>
        </div>
    </nav>

    <!-- Konten Dinamis -->
    <div class="container pb-5">
        @yield('content')
    </div>

    <!-- Bootstrap JS (Untuk dismiss alert dll) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>