<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    use HasFactory;

    protected $fillable = ['category_id', 'title', 'slug', 'abstract', 'cover_image', 'repository_url', 'status'];

    // Relasi: Proyek ini milik sebuah Kategori
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    // Relasi: Proyek memiliki banyak Dokumen
    public function documents()
    {
        return $this->hasMany(Document::class);
    }
}