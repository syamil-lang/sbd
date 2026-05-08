<?php
// database/migrations/2025_01_01_000002_create_instructors_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('instructors', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')
                  ->unique()
                  ->constrained()
                  ->onDelete('cascade');          // 1 user = 1 profil instruktur
            $table->string('kode', 20)->unique(); // dari data: INS-001, INS-002, ...
            $table->string('nama');               // nama lengkap instruktur
            $table->string('slug')->unique();     // untuk URL: /instructors/aj-yawn
            $table->string('headline')->nullable();  // "Senior Developer at Google"
            $table->text('bio')->nullable();
            $table->string('foto')->nullable();
            $table->string('website')->nullable();
            $table->string('linkedin_url')->nullable();
            $table->string('twitter_url')->nullable();
            $table->unsignedInteger('jumlah_learner')->default(0);
            $table->unsignedInteger('jumlah_course')->default(0);
            $table->decimal('rating', 3, 1)->default(0.0); // rata-rata rating
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('instructors');
    }
};