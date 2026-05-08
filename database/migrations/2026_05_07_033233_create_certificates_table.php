<?php
// database/migrations/2025_01_01_000020_create_certificates_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('certificates', function (Blueprint $table) {
            $table->id();
            $table->string('nomor_sertifikat')->unique(); // "CERT-2025-XXXXX"
            $table->foreignId('user_id')
                  ->constrained()
                  ->onDelete('cascade');
            $table->foreignId('course_id')
                  ->nullable()
                  ->constrained()
                  ->onDelete('cascade');
            $table->foreignId('learning_path_id')
                  ->nullable()
                  ->constrained()
                  ->onDelete('cascade');
            $table->foreignId('enrollment_id')
                  ->constrained()
                  ->onDelete('cascade');
            $table->string('nama_user');                  // snapshot nama saat lulus
            $table->string('judul_course');               // snapshot judul course saat lulus
            $table->timestamp('issued_at')->useCurrent(); // kapan sertifikat diterbitkan
            $table->string('file_path')->nullable();      // path file PDF sertifikat
            $table->string('verify_url')->nullable();     // URL verifikasi publik
            $table->timestamps();

            // 1 user hanya bisa dapat 1 sertifikat per course
            $table->unique(['user_id', 'course_id']);
            $table->unique(['user_id', 'learning_path_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('certificates');
    }
};