<?php
// database/migrations/2025_01_01_000009_create_videos_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('videos', function (Blueprint $table) {
            $table->id();
            $table->string('kode', 20)->unique();  // MP4-001T, MP4-002T, ...
            $table->foreignId('chapter_id')
                  ->constrained()
                  ->onDelete('cascade');
            $table->foreignId('course_id')
                  ->constrained()
                  ->onDelete('cascade');
            $table->unsignedTinyInteger('urutan');  // urutan video dalam chapter
            $table->string('judul');
            $table->string('durasi', 20)->nullable();        // "2m 6s", "5m 44s"
            $table->unsignedInteger('durasi_detik')->default(0);
            $table->enum('tipe', [
                'video',
                'audio',
                'article',
            ])->default('video');
            $table->string('video_url')->nullable();  // link video (YouTube/S3/dll)
            $table->boolean('is_preview')->default(false); // bisa ditonton gratis?
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('videos');
    }
};