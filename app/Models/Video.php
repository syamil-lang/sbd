<?php
// app/Models/Video.php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Video extends Model
{
    protected $fillable = [
        'kode',
        'chapter_id',
        'course_id',
        'urutan',
        'judul',
        'durasi',
        'durasi_detik',
        'tipe',
        'video_url',
        'is_preview',
    ];

    protected $casts = [
        'is_preview' => 'boolean',
    ];

    // Relasi ke chapter
    public function chapter()
    {
        return $this->belongsTo(Chapter::class);
    }

    // Relasi ke course
    public function course()
    {
        return $this->belongsTo(Course::class);
    }

    // Relasi ke video_progress per user
    public function videoProgresses()
    {
        return $this->hasMany(VideoProgress::class);
    }
}