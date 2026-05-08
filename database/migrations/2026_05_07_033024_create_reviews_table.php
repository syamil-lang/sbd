<?php
// database/migrations/2025_01_01_000019_create_reviews_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reviews', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')
                  ->constrained()
                  ->onDelete('cascade');
            $table->foreignId('course_id')
                  ->constrained()
                  ->onDelete('cascade');
            $table->foreignId('enrollment_id')
                  ->constrained()
                  ->onDelete('cascade');
            $table->unsignedTinyInteger('rating');       // 1 - 5 bintang
            $table->text('ulasan')->nullable();          // teks review
            $table->boolean('is_visible')->default(true); // bisa disembunyikan admin
            $table->timestamps();

            // 1 user hanya bisa review 1x per course
            $table->unique(['user_id', 'course_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reviews');
    }
};