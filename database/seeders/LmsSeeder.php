<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;
use App\Models\Project;
use Illuminate\Support\Str;

class LmsSeeder extends Seeder
{
    public function run()
    {
        // 1. Buat Kategori Induk
        $catAI = Category::firstOrCreate(['name' => 'Kecerdasan Buatan', 'slug' => 'kecerdasan-buatan']);
        $catWeb = Category::firstOrCreate(['name' => 'Web Development', 'slug' => 'web-development']);
        $catData = Category::firstOrCreate(['name' => 'Data Science', 'slug' => 'data-science']);

        // 2. Daftar 10 Data Proyek/Riset
        $projects = [
            [
                'category_id' => $catAI->id,
                'title' => 'Sistem Pakar Diagnosa Kerusakan Mesin (Forward Chaining)',
                'abstract' => 'Penelitian ini mengembangkan sistem pakar berbasis aturan (rule-based) menggunakan metode Forward Chaining untuk mendeteksi kerusakan awal pada mesin produksi berdasarkan gejala yang diinputkan pengguna.',
                'repository_url' => 'https://github.com/mahasiswa/sistem-pakar-mesin',
            ],
            [
                'category_id' => $catAI->id,
                'title' => 'Implementasi Algoritma A* (A-Star) untuk Pathfinding Game',
                'abstract' => 'Tugas ini mensimulasikan pencarian rute terpendek dan penghindaran rintangan (obstacle avoidance) menggunakan algoritma heuristik A* pada sebuah purwarupa game 2D.',
                'repository_url' => 'https://github.com/mahasiswa/astar-pathfinding',
            ],
            [
                'category_id' => $catAI->id,
                'title' => 'Chatbot Layanan Akademik menggunakan Natural Language Processing (NLP)',
                'abstract' => 'Pengembangan agen percakapan otomatis (chatbot) menggunakan pustaka NLP Python untuk menjawab pertanyaan mahasiswa seputar jadwal, KRS, dan informasi kampus STMIK Mardira Indonesia.',
                'repository_url' => null,
            ],
            [
                'category_id' => $catAI->id,
                'title' => 'Klasifikasi Citra Daun Herbal menggunakan CNN',
                'abstract' => 'Model deep learning berbasis Convolutional Neural Network (CNN) yang dilatih menggunakan dataset gambar daun untuk mengklasifikasikan 10 jenis tanaman herbal nusantara dengan akurasi 92%.',
                'repository_url' => 'https://github.com/mahasiswa/cnn-herbal',
            ],
            [
                'category_id' => $catAI->id,
                'title' => 'Optimasi Rute Distribusi Barang dengan Algoritma Genetika',
                'abstract' => 'Penyelesaian masalah Traveling Salesman Problem (TSP) pada rute logistik menggunakan pendekatan algoritma evolusioner (Genetika) untuk meminimalkan biaya dan waktu tempuh.',
                'repository_url' => null,
            ],
            [
                'category_id' => $catData->id,
                'title' => 'Sistem Rekomendasi E-Commerce (Collaborative Filtering)',
                'abstract' => 'Membangun mesin rekomendasi produk untuk platform jual beli menggunakan metode User-Based Collaborative Filtering berdasarkan histori rating pengguna sebelumnya.',
                'repository_url' => 'https://github.com/mahasiswa/ecommerce-recommender',
            ],
            [
                'category_id' => $catData->id,
                'title' => 'Analisis Sentimen Masyarakat terhadap Kebijakan Publik di Twitter (X)',
                'abstract' => 'Proses text-mining dan analisis sentimen (Positif/Negatif/Netral) dari ekstraksi data Twitter menggunakan algoritma Naive Bayes Classifier.',
                'repository_url' => 'https://github.com/mahasiswa/sentiment-analysis',
            ],
            [
                'category_id' => $catData->id,
                'title' => 'Prediksi Harga Saham menggunakan Regresi Linear Berganda',
                'abstract' => 'Pemodelan machine learning dasar untuk memprediksi fluktuasi harga saham sektor perbankan berdasarkan dataset historis selama 5 tahun terakhir.',
                'repository_url' => null,
            ],
            [
                'category_id' => $catWeb->id,
                'title' => 'Sistem Informasi Manajemen Kasir (POS) Cloud',
                'abstract' => 'Aplikasi Point of Sale (POS) multi-tenant yang dibangun menggunakan Laravel 11. Mendukung manajemen inventaris, laporan keuangan real-time, dan cetak struk termal.',
                'repository_url' => 'https://infinityfree.net/project-pos',
            ],
            [
                'category_id' => $catWeb->id,
                'title' => 'Platform Undangan Pernikahan Digital Interaktif',
                'abstract' => 'Proyek web development komersial berupa layanan pembuatan undangan digital interaktif yang dilengkapi dengan fitur buku tamu digital, integrasi maps, dan pemutar musik latar.',
                'repository_url' => 'https://github.com/mahasiswa/wedding-invitation',
            ]
        ];

        // 3. Masukkan data ke tabel menggunakan Looping
        foreach ($projects as $item) {
            Project::create([
                'category_id' => $item['category_id'],
                'title' => $item['title'],
                'slug' => Str::slug($item['title'] . '-' . rand(100, 999)), // Slug unik
                'abstract' => $item['abstract'],
                'repository_url' => $item['repository_url'],
                'status' => 'published'
            ]);
        }
    }
}