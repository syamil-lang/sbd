<?php
// app/Models/Quiz.php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Quiz extends Model
{
    protected $fillable = [
        'chapter_id',
        'judul',
        'deskripsi',
        'passing_score',
        'durasi_menit',
        'is_active',
    ];

    // Relasi ke chapter
    public function chapter()
    {
        return $this->belongsTo(Chapter::class);
    }

    // Relasi ke pertanyaan
    public function questions()
    {
        return $this->hasMany(QuizQuestion::class)->orderBy('urutan');
    }

    // Relasi ke hasil pengerjaan user
    public function attempts()
    {
        return $this->hasMany(QuizAttempt::class);
    }
}