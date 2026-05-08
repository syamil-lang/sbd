<?php
// database/migrations/xxxx_fix_level_column_in_courses_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('courses', function (Blueprint $table) {
            $table->enum('level', [
                'Beginner',
                'Intermediate',
                'Advanced',
                'General',
                'Beginner + Intermediate',  // ← tambah ini
            ])->default('Beginner')->change();
        });
    }

    public function down(): void
    {
        Schema::table('courses', function (Blueprint $table) {
            $table->enum('level', [
                'Beginner',
                'Intermediate',
                'Advanced',
                'General',
            ])->default('Beginner')->change();
        });
    }
};