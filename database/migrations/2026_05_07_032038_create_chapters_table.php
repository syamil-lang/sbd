<?php
// database/migrations/2025_01_01_000008_create_chapters_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('chapters', function (Blueprint $table) {
            $table->id();
            $table->string('kode', 20)->unique();  // CPT-001T, CPT-002T, ...
            $table->foreignId('course_id')
                  ->constrained()
                  ->onDelete('cascade');
            $table->unsignedTinyInteger('urutan'); // urutan bab: 1, 2, 3, ...
            $table->string('judul');               // "Introduction", "1. ChatGPT Apps..."
            $table->unsignedInteger('jumlah_video')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('chapters');
    }
};