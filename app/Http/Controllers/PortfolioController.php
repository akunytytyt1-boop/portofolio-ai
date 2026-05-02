<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Project;
use App\Models\Category;
use App\Models\Document;
use Illuminate\Support\Str;

class PortfolioController extends Controller
{
    public function index()
    {
        $projects = Project::with('category')->where('status', 'published')->orderBy('created_at', 'desc')->get();
        return view('portfolio.index', compact('projects'));
    }
    public function show($slug)
    {
        // Mencari proyek berdasarkan slug, jika tidak ada akan memunculkan error 404
        $project = Project::with(['category', 'documents'])->where('slug', $slug)->firstOrFail();
        
        return view('portfolio.show', compact('project'));
    }

    public function manage()
    {
        // Menarik data Project beserta relasi Kategorinya
        $projects = Project::with('category')->orderBy('created_at', 'desc')->get();
        return view('portfolio.manage', compact('projects'));
    }

    public function create()
    {
        // Mengirim data kategori ke form agar bisa dipilih di dropdown
        $categories = Category::all();
        return view('portfolio.create', compact('categories'));
    }

    public function store(Request $request)
    {
        // 1. Validasi Input + Validasi File
        $request->validate([
            'title' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'abstract' => 'required',
            'cover_image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048', // Maks 2MB
            'document_file' => 'nullable|mimes:pdf,zip,doc,docx|max:5120', // Maks 5MB
        ]);

        // 2. Proses Upload Gambar Sampul (Jika Ada)
        $coverPath = null;
        if ($request->hasFile('cover_image')) {
            // Menyimpan ke folder storage/app/public/covers
            $coverPath = $request->file('cover_image')->store('covers', 'public');
        }

        // 3. Simpan ke Tabel Projects
        $project = Project::create([
            'title' => $request->title,
            'slug' => Str::slug($request->title . '-' . time()), // Tambah time() agar unik
            'category_id' => $request->category_id,
            'abstract' => $request->abstract,
            'repository_url' => $request->repository_url,
            'cover_image' => $coverPath, // Menyimpan path gambar
            'status' => $request->status ?? 'published'
        ]);

        // 4. Proses Upload Dokumen & Simpan ke Tabel Documents (Jika Ada)
        if ($request->hasFile('document_file')) {
            $file = $request->file('document_file');
            $filePath = $file->store('documents', 'public'); // Simpan fisik file

            Document::create([
                'project_id' => $project->id,
                'file_name' => $file->getClientOriginalName(), // Nama asli file (misal: jurnal.pdf)
                'file_path' => $filePath, // Path lokasi file
                'file_type' => $file->getClientOriginalExtension(), // Ekstensi file (pdf/zip)
            ]);
        }

        return redirect()->route('portfolio.manage')->with('success', 'Riset beserta lampiran berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $project = Project::findOrFail($id);
        $categories = Category::all();
        return view('portfolio.edit', compact('project', 'categories'));
    }

    public function update(Request $request, $id)
    {
        // 1. Validasi Input
        $request->validate([
            'title' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'abstract' => 'required',
            'cover_image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'document_file' => 'nullable|mimes:pdf,zip,doc,docx|max:5120',
        ]);
        
        $project = Project::findOrFail($id);

        // 2. Siapkan array data dasar yang akan di-update
        $updateData = [
            'title' => $request->title,
            'slug' => \Illuminate\Support\Str::slug($request->title . '-' . time()),
            'category_id' => $request->category_id,
            'abstract' => $request->abstract,
            'repository_url' => $request->repository_url,
            'status' => $request->status ?? 'published'
        ];

        // 3. Cek apakah user mengunggah Gambar Sampul BARU
        if ($request->hasFile('cover_image')) {
            // (Opsional: Jika Anda ingin menghapus gambar fisik lama di server, bisa ditambahkan kode Storage::delete disini)
            
            // Simpan gambar baru
            $coverPath = $request->file('cover_image')->store('covers', 'public');
            $updateData['cover_image'] = $coverPath; // Masukkan ke array update
        }

        // Eksekusi update tabel projects
        $project->update($updateData);

        // 4. Cek apakah user mengunggah Dokumen Lampiran BARU
        if ($request->hasFile('document_file')) {
            $file = $request->file('document_file');
            $filePath = $file->store('documents', 'public');

            // Tambahkan record dokumen baru ke tabel documents
            \App\Models\Document::create([
                'project_id' => $project->id,
                'file_name' => $file->getClientOriginalName(),
                'file_path' => $filePath,
                'file_type' => $file->getClientOriginalExtension(),
            ]);
        }
        
        return redirect()->route('portfolio.manage')->with('success', 'Data riset berhasil diperbarui!');
    }

    public function destroy($id)
    {
        Project::findOrFail($id)->delete();
        return redirect()->route('portfolio.manage')->with('success', 'Data berhasil dihapus!');
    }
}