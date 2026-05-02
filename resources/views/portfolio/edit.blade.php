@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white border-bottom-0 pt-4 pb-0">
                <h4 class="fw-bold text-dark"><i class="bi bi-pencil-square me-2 text-warning"></i>Edit Data Riset / Proyek</h4>
            </div>
            <div class="card-body p-4">
                <!-- WAJIB ADA ENCTYPE AGAR BISA UPLOAD FILE -->
                <form action="{{ route('portfolio.update', $project->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    
                    <div class="row">
                        <div class="col-md-7 mb-3">
                            <label class="form-label fw-medium">Judul Riset / Proyek</label>
                            <input type="text" name="title" class="form-control" value="{{ $project->title }}" required>
                        </div>
                        <div class="col-md-5 mb-3">
                            <label class="form-label fw-medium">Kategori</label>
                            <select name="category_id" class="form-select" required>
                                <option value="" disabled>Pilih Kategori...</option>
                                @foreach($categories as $category)
                                    <option value="{{ $category->id }}" {{ $project->category_id == $category->id ? 'selected' : '' }}>
                                        {{ $category->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <!-- BAGIAN UPLOAD FILE (SUDAH DITAMBAHKAN) -->
                    <div class="row mb-3 p-3 bg-light rounded-3 border">
                        <div class="col-md-6 mb-3 mb-md-0">
                            <label class="form-label fw-medium text-primary"><i class="bi bi-image me-1"></i>Ubah Gambar Sampul</label>
                            
                            <!-- Menampilkan Gambar Lama Jika Ada -->
                            @if($project->cover_image)
                                <div class="mb-2">
                                    <img src="{{ asset('storage/' . $project->cover_image) }}" alt="Cover Lama" class="img-thumbnail" style="height: 80px; object-fit: cover;">
                                </div>
                            @endif
                            
                            <input type="file" name="cover_image" class="form-control form-control-sm" accept="image/jpeg, image/png, image/jpg">
                            <small class="text-muted">Biarkan kosong jika tidak ingin mengubah gambar lama.</small>
                        </div>
                        
                        <div class="col-md-6">
                            <label class="form-label fw-medium text-danger"><i class="bi bi-file-earmark-pdf me-1"></i>Tambah/Ubah Dokumen</label>
                            
                            <!-- Indikator Dokumen Lama -->
                            @if($project->documents->count() > 0)
                                <div class="mb-2">
                                    <span class="badge bg-secondary"><i class="bi bi-paperclip"></i> Terdapat {{ $project->documents->count() }} dokumen tersimpan</span>
                                </div>
                            @endif
                            
                            <input type="file" name="document_file" class="form-control form-control-sm" accept=".pdf,.zip,.docx">
                            <small class="text-muted">Upload file baru untuk menambah lampiran dokumen.</small>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-medium">Tautan Repositori / URL Sistem (Opsional)</label>
                        <input type="url" name="repository_url" class="form-control" value="{{ $project->repository_url }}">
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label fw-medium">Status Publikasi</label>
                            <select name="status" class="form-select">
                                <option value="published" {{ $project->status == 'published' ? 'selected' : '' }}>Dipublikasikan</option>
                                <option value="draft" {{ $project->status == 'draft' ? 'selected' : '' }}>Draft (Sembunyikan)</option>
                            </select>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-medium">Abstrak / Deskripsi Lengkap</label>
                        <textarea name="abstract" class="form-control" rows="6" required>{{ $project->abstract }}</textarea>
                    </div>

                    <hr class="mb-4">
                    <div class="d-flex justify-content-end gap-2">
                        <a href="{{ route('portfolio.manage') }}" class="btn btn-light border"><i class="bi bi-x-circle me-1"></i>Batal</a>
                        <button type="submit" class="btn btn-primary"><i class="bi bi-arrow-repeat me-1"></i>Perbarui Data</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection