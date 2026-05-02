<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin - Portofolio AI</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        body { background: linear-gradient(135deg, #a1c4fd 0%, #c2e9fb 100%); height: 100vh; display: flex; align-items: center; justify-content: center; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        .login-card { background: rgba(255, 255, 255, 0.85); backdrop-filter: blur(10px); border-radius: 20px; border: 1px solid rgba(255,255,255,0.5); box-shadow: 0 15px 35px rgba(0,0,0,0.1); overflow: hidden; width: 100%; max-width: 400px; }
    </style>
</head>
<body>

<div class="login-card p-5">
    <div class="text-center mb-4">
        <div class="bg-primary bg-opacity-10 text-primary rounded-circle d-inline-flex p-3 mb-3">
            <i class="bi bi-shield-lock-fill fs-1"></i>
        </div>
        <h4 class="fw-bold text-dark">Otorisasi Sistem</h4>
        <p class="text-muted small">Silakan login untuk mengelola repositori</p>
    </div>

    @if($errors->any())
        <div class="alert alert-danger py-2 text-center small border-0 shadow-sm">
            {{ $errors->first() }}
        </div>
    @endif

    <form action="{{ route('authenticate') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label class="form-label fw-medium small text-secondary">Alamat Email</label>
            <div class="input-group mb-3 shadow-sm border rounded-3 overflow-hidden">
                <span class="input-group-text bg-white border-0"><i class="bi bi-envelope text-muted"></i></span>
                <input type="email" name="email" class="form-control border-0 shadow-none" value="{{ old('email') }}" placeholder="admin@portofolio.com" required autofocus>
            </div>
        </div>

        <div class="mb-4">
            <label class="form-label fw-medium small text-secondary">Kata Sandi</label>
            <div class="input-group mb-3 shadow-sm border rounded-3 overflow-hidden">
                <span class="input-group-text bg-white border-0"><i class="bi bi-key text-muted"></i></span>
                <input type="password" name="password" class="form-control border-0 shadow-none" placeholder="••••••••" required>
            </div>
        </div>

        <button type="submit" class="btn btn-primary w-100 py-2 fw-bold rounded-pill shadow-sm mb-4">
            Masuk Sistem <i class="bi bi-box-arrow-in-right ms-1"></i>
        </button>
        
        <!-- CATATAN UNTUK DOSEN / PENILAI -->
        <div class="alert mt-2 p-3 border-0 shadow-sm rounded-4" style="background: rgba(161, 196, 253, 0.15); border-left: 4px solid #a1c4fd !important;">
            <p class="fw-bold text-primary mb-2" style="font-size: 0.85rem;">
                <i class="bi bi-info-circle-fill me-1"></i> Informasi Akses Penilaian:
            </p>
            <div class="d-flex align-items-center mb-1">
                <i class="bi bi-person me-2 text-secondary"></i>
                <span class="small font-monospace text-dark user-select-all">admin@portofolio.com</span>
            </div>
            <div class="d-flex align-items-center">
                <i class="bi bi-asterisk me-2 text-secondary"></i>
                <span class="small font-monospace text-dark user-select-all">admin12345</span>
            </div>
        </div>
        
        <div class="text-center mt-4">
            <a href="{{ route('portfolio.index') }}" class="text-decoration-none text-secondary small fw-medium">
                <i class="bi bi-arrow-left"></i> Kembali ke Beranda Publik
            </a>
        </div>
    </form>
</div>

</body>
</html>