@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white border-bottom-0 pt-4 pb-0">
                <h4 class="fw-bold text-dark"><i class="bi bi-journal-plus me-2 text-primary"></i>Tambah Data Baru</h4>
            </div>
            <div class="card-body p-4">
                <!-- WAJIB ADA ENCTYPE AGAR BISA UPLOAD FILE -->
                <form action="{{ route('portfolio.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    
                    <div class="row">
                        <div class="col-md-7 mb-3">
                            <label class="form-label fw-medium">Judul Riset / Proyek</label>
                            <input type="text" name="title" class="form-control" required>
                        </div>
                        <div class="col-md-5 mb-3">
                            <label class="form-label fw-medium">Kategori Matakuliah</label>
                            <select name="category_id" class="form-select" required>
                                <option value="" selected disabled>Pilih Kategori...</option>
                                @foreach($categories as $category)
                                    <option value="{{ $category->id }}">{{ $category->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <!-- BAGIAN UPLOAD FILE (BARU) -->
                    <div class="row mb-3 p-3 bg-light rounded-3 border">
                        <div class="col-md-6 mb-3 mb-md-0">
                            <label class="form-label fw-medium text-primary"><i class="bi bi-image me-1"></i>Gambar Sampul (Thumbnail)</label>
                            <input type="file" name="cover_image" class="form-control form-control-sm" accept="image/jpeg, image/png, image/jpg">
                            <small class="text-muted">Format: JPG/PNG. Maks 2MB.</small>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-medium text-danger"><i class="bi bi-file-earmark-pdf me-1"></i>Dokumen Lampiran (PDF)</label>
                            <input type="file" name="document_file" class="form-control form-control-sm" accept=".pdf,.zip,.docx">
                            <small class="text-muted">Bisa berupa Laporan/Jurnal. Maks 5MB.</small>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label fw-medium">Tautan Repositori (Opsional)</label>
                            <input type="url" name="repository_url" class="form-control" placeholder="https://github.com/...">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-medium">Status Publikasi</label>
                            <select name="status" class="form-select">
                                <option value="published" selected>Publikasikan Langsung</option>
                                <option value="draft">Simpan sebagai Draft</option>
                            </select>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-medium">Abstrak / Deskripsi</label>
                        <textarea name="abstract" class="form-control" rows="5" required></textarea>
                    </div>

                    <hr class="mb-4">
                    <div class="d-flex justify-content-end gap-2">
                        <a href="{{ route('portfolio.manage') }}" class="btn btn-light border"><i class="bi bi-x-circle me-1"></i>Batal</a>
                        <button type="submit" class="btn btn-primary"><i class="bi bi-save me-1"></i>Simpan Data</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection