<?php
// database/migrations/2025_01_01_000001_create_topics_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('topics', function (Blueprint $table) {
            $table->id();
            $table->string('kode', 20)->unique();   // contoh: TECH-001, BUS-001
            $table->string('nama');                  // contoh: APIs, Agile, ...
            $table->string('kategori', 50);          // contoh: Technology, Business, Creative
            $table->string('slug')->unique();        // untuk URL: /topics/apis
            $table->text('deskripsi')->nullable();
            $table->string('icon')->nullable();      // path ikon kategori
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('topics');
    }
};