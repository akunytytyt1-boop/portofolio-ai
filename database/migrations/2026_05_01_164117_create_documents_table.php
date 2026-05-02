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
    Schema::create('documents', function (Blueprint $table) {
        $table->id();
        // Foreign Key ke tabel projects
        $table->foreignId('project_id')->constrained('projects')->onDelete('cascade');
        
        $table->string('file_name'); // Contoh: "Laporan_Blackbox_Testing.pdf"
        $table->string('file_path'); // Contoh: "documents/riset1.pdf"
        $table->string('file_type'); // Contoh: "pdf", "zip", "docx"
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('documents');
    }
};
