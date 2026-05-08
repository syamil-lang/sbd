<?php
// database/migrations/2025_01_01_000016_create_enrollments_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('enrollments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')
                  ->constrained()
                  ->onDelete('cascade');
            // Bisa enroll course ATAU learning path
            $table->foreignId('course_id')
                  ->nullable()
                  ->constrained()
                  ->onDelete('cascade');
            $table->foreignId('learning_path_id')
                  ->nullable()
                  ->constrained()
                  ->onDelete('cascade');
            $table->decimal('progress', 5, 2)->default(0.00); // 0.00 - 100.00 (%)
            $table->enum('status', [
                'active',       // sedang belajar
                'completed',    // sudah selesai
                'dropped',      // berhenti di tengah
            ])->default('active');
            $table->timestamp('enrolled_at')->useCurrent();
            $table->timestamp('completed_at')->nullable();    // kapan selesai
            $table->timestamps();

            // 1 user tidak bisa enroll course yang sama 2x
            $table->unique(['user_id', 'course_id']);
            $table->unique(['user_id', 'learning_path_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('enrollments');
    }
};