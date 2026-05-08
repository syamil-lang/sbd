<?php
// app/Models/Chapter.php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Chapter extends Model
{
    protected $fillable = [
        'kode',
        'course_id',
        'urutan',
        'judul',
        'jumlah_video',
    ];

    // Relasi ke course
    public function course()
    {
        return $this->belongsTo(Course::class);
    }

    // Relasi ke videos
    public function videos()
    {
        return $this->hasMany(Video::class)->orderBy('urutan');
    }

    // Relasi ke quizzes
    public function quizzes()
    {
        return $this->hasMany(Quiz::class);
    }
}