<?php
// database/migrations/2025_01_01_000010_create_quizzes_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('quizzes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('chapter_id')
                  ->constrained()
                  ->onDelete('cascade');
            $table->string('judul');                         // "Chapter 1 Quiz"
            $table->text('deskripsi')->nullable();
            $table->unsignedTinyInteger('passing_score')
                  ->default(70);                             // nilai minimum lulus (%)
            $table->unsignedTinyInteger('durasi_menit')
                  ->nullable();                              // batas waktu quiz
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('quizzes');
    }
};