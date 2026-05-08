<?php
// database/migrations/2025_01_01_000021_create_user_skills_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('user_skills', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')
                  ->constrained()
                  ->onDelete('cascade');
            $table->foreignId('skill_id')
                  ->constrained()
                  ->onDelete('cascade');
            $table->foreignId('course_id')
                  ->constrained()
                  ->onDelete('cascade');            // skill didapat dari course mana
            $table->foreignId('certificate_id')
                  ->nullable()
                  ->constrained()
                  ->onDelete('set null');           // link ke sertifikat
            $table->timestamp('obtained_at')
                  ->useCurrent();                  // kapan skill diperoleh
            $table->timestamps();

            // 1 user tidak bisa punya skill yang sama dari course yang sama 2x
            $table->unique(['user_id', 'skill_id', 'course_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('user_skills');
    }
};