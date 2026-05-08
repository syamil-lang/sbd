<?php
// database/migrations/2025_01_01_000017_create_video_progress_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('video_progress', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')
                  ->constrained()
                  ->onDelete('cascade');
            $table->foreignId('video_id')
                  ->constrained()
                  ->onDelete('cascade');
            $table->foreignId('enrollment_id')
                  ->constrained()
                  ->onDelete('cascade');
            $table->unsignedInteger('detik_terakhir')->default(0); // detik terakhir ditonton
            $table->boolean('is_completed')->default(false);        // sudah ditonton habis?
            $table->timestamp('last_watched_at')->useCurrent();     // kapan terakhir nonton
            $table->timestamps();

            // 1 user hanya punya 1 progress per video
            $table->unique(['user_id', 'video_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('video_progress');
    }
};