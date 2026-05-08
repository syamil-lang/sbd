<?php
// database/migrations/2025_01_01_000012_create_learning_paths_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('learning_paths', function (Blueprint $table) {
            $table->id();
            $table->string('judul');
            $table->string('slug')->unique();
            $table->text('deskripsi')->nullable();
            $table->string('thumbnail')->nullable();
            $table->foreignId('topic_id')
                  ->nullable()
                  ->constrained()
                  ->onDelete('set null');             // kategori learning path
            $table->enum('level', [
                'Beginner',
                'Intermediate',
                'Advanced',
                'General',
            ])->default('Beginner');
            $table->unsignedInteger('durasi_detik')->default(0);  // total durasi semua course
            $table->unsignedInteger('jumlah_course')->default(0); // total course di path ini
            $table->unsignedInteger('jumlah_learner')->default(0);
            $table->decimal('rating', 3, 1)->default(0.0);
            $table->enum('status', [
                'draft',
                'published',
                'archived',
            ])->default('published');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('learning_paths');
    }
};