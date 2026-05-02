@extends('layouts.app')

@section('content')
<!-- CSS Tambahan Khusus Dashboard -->
<style>
    .admin-card { border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.04); background: #ffffff; border: 1px solid rgba(0,0,0,0.05); }
    .table > :not(caption) > * > * { padding: 1.2rem 1.5rem; vertical-align: middle; }
    .table thead th { background-color: #f8f9fa; color: #495057; font-weight: 700; text-transform: uppercase; font-size: 0.85rem; letter-spacing: 0.5px; border-bottom: 2px solid #e9ecef; }
    .table tbody tr { transition: background-color 0.2s; }
    .table tbody tr:hover { background-color: #f8f9fa; }
    .btn-action { width: 36px; height: 36px; padding: 0; display: inline-flex; align-items: center; justify-content: center; border-radius: 10px; transition: all 0.2s; }
    .btn-action:hover { transform: translateY(-2px); }
</style>

<div class="row mb-4 align-items-center mt-2">
    <div class="col-md-6">
        <h3 class="fw-bold mb-1 text-dark"><i class="bi bi-speedometer2 text-primary me-2"></i>Panel Kelola Riset</h3>
        <p class="text-muted mb-0 ms-4 ps-2">Manajemen *database* repositori akademik AI</p>
    </div>
    <div class="col-md-6 text-md-end mt-3 mt-md-0">
        <a href="{{ route('portfolio.create') }}" class="btn btn-primary rounded-pill px-4 shadow-sm fw-bold">
            <i class="bi bi-plus-lg me-2"></i>Tambah Data
        </a>
    </div>
</div>

@if(session('success'))
    <div class="alert alert-success border-0 shadow-sm rounded-4 mb-4" role="alert">
        <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
    </div>
@endif

<div class="card admin-card overflow-hidden">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-borderless mb-0">
                <thead>
                    <tr>
                        <th class="ps-4">Informasi Proyek</th>
                        <th>Kategori</th>
                        <th>Repositori</th>
                        <th class="text-center pe-4">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($projects as $project)
                    <tr class="border-bottom">
                        <td class="ps-4">
                            <h6 class="fw-bold text-dark mb-1">{{ $project->title }}</h6>
                            <small class="text-muted text-truncate d-inline-block" style="max-width: 300px;">
                                {{ $project->abstract }}
                            </small>
                        </td>
                        <td>
                            <span class="badge bg-primary bg-opacity-10 text-primary border border-primary border-opacity-25 rounded-pill px-3 py-2 fw-semibold">
                                {{ $project->category->name }}
                            </span>
                        </td>
                        <td>
                            @if($project->repository_url)
                                <a href="{{ $project->repository_url }}" target="_blank" class="text-decoration-none text-primary fw-medium btn btn-sm btn-light rounded-pill px-3">
                                    <i class="bi bi-link-45deg me-1"></i> Buka Tautan
                                </a>
                            @else
                                <span class="badge bg-light text-secondary rounded-pill px-3 py-2"><i class="bi bi-dash"></i> Kosong</span>
                            @endif
                        </td>
                        <td class="text-center pe-4">
                            <div class="d-flex justify-content-center gap-2">
                                <a href="{{ route('portfolio.edit', $project->id) }}" class="btn btn-outline-warning btn-action shadow-sm" title="Edit">
                                    <i class="bi bi-pencil-fill"></i>
                                </a>
                                <form action="{{ route('portfolio.destroy', $project->id) }}" method="POST" onsubmit="return confirm('Hapus proyek ini secara permanen?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-outline-danger btn-action shadow-sm" title="Hapus">
                                        <i class="bi bi-trash-fill"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="text-center py-5">
                            <div class="p-4 rounded-circle bg-light d-inline-block mb-3">
                                <i class="bi bi-folder-x fs-1 text-secondary"></i>
                            </div>
                            <h5 class="fw-bold text-dark mb-1">Database Kosong</h5>
                            <p class="text-muted">Belum ada riset atau proyek yang dimasukkan.</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection