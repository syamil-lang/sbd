<?php
// database/migrations/2025_01_01_000018_create_quiz_attempts_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('quiz_attempts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')
                  ->constrained()
                  ->onDelete('cascade');
            $table->foreignId('quiz_id')
                  ->constrained()
                  ->onDelete('cascade');
            $table->foreignId('enrollment_id')
                  ->constrained()
                  ->onDelete('cascade');
            $table->unsignedTinyInteger('attempt_ke');         // percobaan ke-1, ke-2, dst
            $table->decimal('skor', 5, 2)->default(0.00);      // 0.00 - 100.00
            $table->unsignedInteger('benar')->default(0);      // jumlah jawaban benar
            $table->unsignedInteger('salah')->default(0);      // jumlah jawaban salah
            $table->unsignedInteger('total_soal')->default(0); // total soal
            $table->boolean('is_passed')->default(false);      // lulus atau tidak
            $table->json('jawaban')->nullable();               // simpan detail jawaban user
            $table->unsignedInteger('durasi_detik')->nullable(); // berapa lama ngerjain
            $table->timestamp('started_at')->useCurrent();
            $table->timestamp('finished_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('quiz_attempts');
    }
};