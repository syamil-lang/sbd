<?php
// database/migrations/2025_01_01_000014_create_path_contents_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('path_contents', function (Blueprint $table) {
            $table->id();
            $table->foreignId('learning_path_id')
                  ->constrained()
                  ->onDelete('cascade');
            $table->foreignId('course_id')
                  ->constrained()
                  ->onDelete('cascade');
            $table->unsignedTinyInteger('urutan');  // urutan course dalam path
            $table->timestamps();

            // 1 course tidak bisa duplikat dalam path yang sama
            $table->unique(['learning_path_id', 'course_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('path_contents');
    }
};