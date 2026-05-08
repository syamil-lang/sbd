<?php
// database/migrations/2025_01_01_000011_create_quiz_questions_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('quiz_questions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('quiz_id')
                  ->constrained()
                  ->onDelete('cascade');
            $table->unsignedTinyInteger('urutan');           // urutan soal: 1, 2, 3
            $table->text('pertanyaan');                      // teks soal
            $table->string('pilihan_a');                     // opsi jawaban A
            $table->string('pilihan_b');                     // opsi jawaban B
            $table->string('pilihan_c')->nullable();         // opsi jawaban C
            $table->string('pilihan_d')->nullable();         // opsi jawaban D
            $table->enum('jawaban_benar', ['a', 'b', 'c', 'd']); // kunci jawaban
            $table->text('penjelasan')->nullable();          // penjelasan jawaban
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('quiz_questions');
    }
};