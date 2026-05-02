@extends('layouts.app')

@section('content')
<!-- CSS Khusus Vibes Anime / Game UI -->
<style>
    @import url('https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;800&display=swap');

    body {
        font-family: 'Nunito', sans-serif;
        background: linear-gradient(135deg, #a1c4fd 0%, #c2e9fb 100%);
        background-attachment: fixed;
    }

    .navbar {
        background: rgba(255, 255, 255, 0.4) !important;
        backdrop-filter: blur(15px);
        -webkit-backdrop-filter: blur(15px);
        border-bottom: 1px solid rgba(255, 255, 255, 0.6);
        box-shadow: 0 4px 30px rgba(0, 0, 0, 0.05) !important;
    }
    .navbar-brand { color: #4758b8 !important; font-weight: 800; }
    .navbar-brand i { color: #ffb7b2 !important; }
    .navbar .btn-outline-light { border-color: #4758b8 !important; color: #4758b8 !important; font-weight: 600;}
    .navbar .btn-outline-light:hover { background: #4758b8 !important; color: white !important; }

    .glass-card {
        background: rgba(255, 255, 255, 0.7);
        backdrop-filter: blur(12px);
        -webkit-backdrop-filter: blur(12px);
        border: 2px solid rgba(255, 255, 255, 0.9);
        border-radius: 24px;
        box-shadow: 0 10px 30px rgba(161, 196, 253, 0.4);
        transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
    }
    .glass-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 20px 40px rgba(161, 196, 253, 0.6);
        border-color: #ffb7b2;
    }

    .floating-avatar {
        animation: float 4s ease-in-out infinite;
        border: 6px solid rgba(255, 255, 255, 0.9);
        box-shadow: 0 20px 40px rgba(0,0,0,0.15);
        border-radius: 40% 60% 70% 30% / 40% 50% 60% 50%; 
        transition: all 0.5s ease;
        background-color: #fff;
    }
    .floating-avatar:hover {
        border-radius: 50%;
        transform: scale(1.05) rotate(5deg);
    }

    @keyframes float {
        0% { transform: translateY(0px); }
        50% { transform: translateY(-20px); }
        100% { transform: translateY(0px); }
    }

    .btn-kawaii {
        background: linear-gradient(135deg, #ff9a9e 0%, #fecfef 100%);
        border: none;
        color: #d81b60;
        font-weight: 800;
        border-radius: 50px;
        padding: 12px 30px;
        transition: all 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);
    }
    .btn-kawaii:hover {
        transform: translateY(-5px) scale(1.05);
        box-shadow: 0 15px 25px rgba(255, 154, 158, 0.5);
        color: #d81b60;
    }

    .badge-kawaii { background: #ffb7b2; color: #fff; border: 1px solid #ff9a9e; }
    
    .info-tag {
        background: rgba(255, 255, 255, 0.5);
        border: 1px solid rgba(255, 255, 255, 0.8);
        color: #4758b8;
        font-weight: 700;
        border-radius: 15px;
        transition: all 0.3s;
    }
    .info-tag:hover { background: rgba(255, 255, 255, 0.9); transform: translateY(-2px); }
    
    .text-title { color: #32325d; font-weight: 800; }
    html { scroll-behavior: smooth; }
</style>

<!-- Hero Section -->
<div class="row align-items-center mb-5 glass-card p-5 mt-3 mx-1">
    <div class="col-lg-8 order-2 order-lg-1 mt-4 mt-lg-0">
        <span class="badge badge-kawaii px-3 py-2 rounded-pill mb-3 fs-6">
            <i class="bi bi-stars me-1"></i> Akademi Sistem Pakar
        </span>
        <h1 class="display-5 text-title mb-3">Eksplorasi Kecerdasan Buatan & Logika</h1>
        <p class="lead text-secondary mb-4 fw-medium" style="color: #525f7f !important;">
            Yokoso! Selamat datang di arsip digital saya. Ruang ini didedikasikan untuk mendokumentasikan jurnal, tugas pemrograman, dan *quest* riset akademik.
        </p>
        
        <!-- Identitas Mahasiswa -->
        <div class="d-flex flex-wrap gap-2 mb-4">
            <div class="info-tag px-3 py-2 shadow-sm"><i class="bi bi-person-badge text-primary me-2"></i>NIM: 23110315</div>
            <div class="info-tag px-3 py-2 shadow-sm"><i class="bi bi-building text-primary me-2"></i>STMIK Mardira Indonesia</div>
            <div class="info-tag px-3 py-2 shadow-sm"><i class="bi bi-laptop text-primary me-2"></i>Teknik Informatika - Smt 6</div>
            <div class="info-tag px-3 py-2 shadow-sm"><i class="bi bi-geo-alt text-primary me-2"></i>Bandung</div>
        </div>
        
        <a href="#katalog-tugas" class="btn btn-kawaii shadow-sm mt-2">
            <i class="bi bi-controller me-2"></i>Mulai Eksplorasi
        </a>
    </div>
    
    <div class="col-lg-4 order-1 order-lg-2 d-flex justify-content-center">
        <!-- Avatar Foto Asli -->
        <img src="{{ asset('images/foto-profil.jpeg') }}" 
             alt="Profile" class="img-fluid floating-avatar" style="width: 280px; height: 280px; object-fit: cover;">
    </div>
</div>

<!-- Section Katalog Tugas -->
<div id="katalog-tugas" class="d-flex justify-content-between align-items-end mb-4 pt-4 px-2">
    <div>
        <h3 class="fw-bold text-title mb-1"><i class="bi bi-journal-bookmark-fill text-primary me-2"></i>Katalog *Quest* (Tugas)</h3>
        <p class="mb-0 fw-bold" style="color: #4758b8;">Menampilkan {{ $projects->count() }} data *quest* yang telah diselesaikan.</p>
    </div>
</div>

<!-- Grid Cards -->
<div class="row g-4 mb-5 px-2">
    @forelse($projects as $project)
    <div class="col-md-6 col-lg-4">
        <div class="card h-100 glass-card p-2 border-0 d-flex flex-column">
            <div class="card-body p-3">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <!-- Kategori (Teks Pendek di dalam Pil) -->
                    <span class="badge bg-white text-primary border border-primary rounded-pill px-3 py-2 shadow-sm fw-bold">
                        {{ $project->category->name }}
                    </span>
                    <i class="bi bi-cpu fs-4 text-primary opacity-50"></i>
                </div>
                
                <a href="{{ route('portfolio.show', $project->slug) }}" class="text-decoration-none">
                    <h5 class="card-title fw-bold text-title mb-3">{{ $project->title }}</h5>
                </a>
                
                <!-- Abstrak (Akan terpotong otomatis jika melebihi 3 baris) -->
                <p class="card-text fw-medium" style="color: #525f7f; display: -webkit-box; -webkit-line-clamp: 3; -webkit-box-orient: vertical; overflow: hidden; text-overflow: ellipsis;">
                    {{ $project->abstract }}
                </p>
            </div>
            
            <div class="card-footer bg-transparent border-0 p-3 pt-0 mt-auto">
                @if($project->repository_url)
                    <a href="{{ $project->repository_url }}" target="_blank" class="btn w-100 rounded-pill fw-bold shadow-sm" style="background: rgba(255,255,255,0.9); color: #4758b8; border: 2px solid #a1c4fd;">
                        <i class="bi bi-play-circle-fill me-2 text-primary"></i>Buka Tautan
                    </a>
                @else
                    <button class="btn w-100 rounded-pill fw-bold" style="background: rgba(255,255,255,0.4); color: #9aa2b1; border: 2px dashed #cbd5e1;" disabled>
                        <i class="bi bi-lock-fill me-2"></i>Terkunci
                    </button>
                @endif
            </div>
        </div>
    </div>
    @empty
    <div class="col-12 text-center py-5 glass-card">
        <i class="bi bi-emoji-dizzy display-1 text-primary opacity-50 mb-3 d-block"></i>
        <h4 class="text-title fw-bold">Belum Ada *Quest* Diselesaikan</h4>
        <p class="fw-medium text-secondary">Data tugas kecerdasan buatan masih kosong di *database*.</p>
    </div>
    @endforelse
</div>
@endsection