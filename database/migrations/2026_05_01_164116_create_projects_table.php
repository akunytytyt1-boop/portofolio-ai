<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
{
    Schema::create('projects', function (Blueprint $table) {
        $table->id();
        // Foreign Key ke tabel categories
        $table->foreignId('category_id')->constrained('categories')->onDelete('cascade');
        
        $table->string('title');
        $table->string('slug')->unique();
        $table->text('abstract'); // Deskripsi panjang/abstrak riset
        $table->string('cover_image')->nullable(); // URL/Path untuk thumbnail
        $table->string('repository_url')->nullable(); 
        $table->enum('status', ['draft', 'published'])->default('published');
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('projects');
    }
};
