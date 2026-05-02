@extends('layouts.app')

@section('content')
<div class="row justify-content-center mt-4 mb-5">
    <div class="col-lg-10">
        
        <a href="{{ route('portfolio.index') }}" class="btn btn-light rounded-pill mb-4 shadow-sm text-primary fw-bold px-4">
            <i class="bi bi-arrow-left-circle-fill me-2"></i>Kembali ke Katalog
        </a>

        <div class="card border-0 shadow-lg overflow-hidden" style="border-radius: 24px; background: rgba(255, 255, 255, 0.9);">
            
            <!-- TAMPILKAN GAMBAR SAMPUL JIKA ADA -->
            @if($project->cover_image)
                <div style="height: 350px; overflow: hidden; background: #f8f9fa;">
                    <img src="{{ asset('storage/' . $project->cover_image) }}" alt="{{ $project->title }}" style="width: 100%; height: 100%; object-fit: cover;">
                </div>
            @endif

            <div class="card-body p-5">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <span class="badge bg-primary bg-opacity-10 text-primary px-3 py-2 rounded-pill fw-bold">
                        <i class="bi bi-tag-fill me-1"></i> {{ $project->category->name }}
                    </span>
                </div>

                <h1 class="fw-bold text-dark mb-4">{{ $project->title }}</h1>
                
                <div class="p-4 mb-4 rounded-4 bg-light" style="border-left: 5px solid #a1c4fd;">
                    <p class="mb-0 fw-medium text-secondary" style="line-height: 1.8; white-space: pre-wrap;">{{ $project->abstract }}</p>
                </div>

                <div class="mt-5 d-flex flex-wrap gap-3">
                    @if($project->repository_url)
                        <a href="{{ $project->repository_url }}" target="_blank" class="btn btn-primary rounded-pill px-4 fw-bold shadow-sm">
                            <i class="bi bi-play-circle-fill me-2"></i> Buka Repositori
                        </a>
                    @endif

                    <!-- TAMPILKAN TOMBOL DOWNLOAD JIKA ADA DOKUMEN -->
                    @if($project->documents->count() > 0)
                        @foreach($project->documents as $doc)
                            <a href="{{ asset('storage/' . $doc->file_path) }}" target="_blank" class="btn btn-outline-danger rounded-pill px-4 fw-bold shadow-sm">
                                <i class="bi bi-file-earmark-pdf-fill me-2"></i> Unduh {{ $doc->file_name }}
                            </a>
                        @endforeach
                    @endif
                </div>

            </div>
        </div>
        
    </div>
</div>
@endsection