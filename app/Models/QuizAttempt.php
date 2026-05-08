<?php
// app/Models/QuizAttempt.php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class QuizAttempt extends Model
{
    protected $fillable = [
        'user_id',
        'quiz_id',
        'enrollment_id',
        'attempt_ke',
        'skor',
        'benar',
        'salah',
        'total_soal',
        'is_passed',
        'jawaban',
        'durasi_detik',
        'started_at',
        'finished_at',
    ];

    protected $casts = [
        'is_passed'   => 'boolean',
        'jawaban'     => 'array',  // otomatis encode/decode JSON
        'skor'        => 'float',
        'started_at'  => 'datetime',
        'finished_at' => 'datetime',
    ];

    // Relasi ke user
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Relasi ke quiz
    public function quiz()
    {
        return $this->belongsTo(Quiz::class);
    }

    // Relasi ke enrollment
    public function enrollment()
    {
        return $this->belongsTo(Enrollment::class);
    }

    // Hitung skor otomatis
    public function hitungSkor(): float
    {
        if ($this->total_soal === 0) return 0;
        return round(($this->benar / $this->total_soal) * 100, 2);
    }
}