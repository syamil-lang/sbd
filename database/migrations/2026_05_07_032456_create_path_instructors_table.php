<?php
// database/migrations/2025_01_01_000015_create_path_instructors_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('path_instructors', function (Blueprint $table) {
            $table->id();
            $table->foreignId('learning_path_id')
                  ->constrained()
                  ->onDelete('cascade');
            $table->foreignId('instructor_id')
                  ->constrained()
                  ->onDelete('cascade');
            $table->timestamps();

            // 1 instruktur tidak bisa duplikat dalam path yang sama
            $table->unique(['learning_path_id', 'instructor_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('path_instructors');
    }
};