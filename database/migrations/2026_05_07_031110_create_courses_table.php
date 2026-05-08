<?php
// database/migrations/2025_01_01_000004_create_courses_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('courses', function (Blueprint $table) {
            $table->id();
            $table->string('kode', 20)->unique();
            $table->foreignId('topic_id')
                  ->constrained()
                  ->onDelete('restrict');
            $table->string('judul');
            $table->string('slug')->unique();
            $table->enum('level', [
                'Beginner',
                'Intermediate',
                'Advanced',
                'General',
                'Beginner + Intermediate',
            ])->default('Beginner');
            $table->string('durasi', 20)->nullable();
            $table->unsignedInteger('durasi_detik')->default(0);
            $table->date('tanggal_rilis')->nullable();
            $table->decimal('rating', 3, 1)->default(0.0);
            $table->unsignedInteger('jumlah_rating')->default(0);
            $table->unsignedInteger('jumlah_learner')->default(0);
            $table->text('deskripsi')->nullable();
            $table->string('thumbnail')->nullable();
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
        Schema::dropIfExists('courses');
    }
};