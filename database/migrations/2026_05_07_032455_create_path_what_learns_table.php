<?php
// database/migrations/2025_01_01_000013_create_path_what_learns_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('path_what_learns', function (Blueprint $table) {
            $table->id();
            $table->foreignId('learning_path_id')
                  ->constrained()
                  ->onDelete('cascade');
            $table->string('poin');   // "Build real-world projects", "Master React hooks"
            $table->unsignedTinyInteger('urutan')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('path_what_learns');
    }
};