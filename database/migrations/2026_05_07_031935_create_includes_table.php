<?php
// database/migrations/2025_01_01_000007_create_includes_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('includes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('course_id')
                  ->constrained()
                  ->onDelete('cascade');
            $table->string('item');   // "Certificate of completion", "1 project file", ...
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('includes');
    }
};