<?php
// database/migrations/2025_01_01_000003_create_skills_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('skills', function (Blueprint $table) {
            $table->id();
            $table->string('kode', 20)->unique(); // dari data: SKL-0001, SKL-0002, ...
            $table->string('nama');               // dari data: .NET Framework, 2D Animation, ...
            $table->string('slug')->unique();     // untuk URL: /skills/net-framework
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('skills');
    }
};