<?php
// app/Models/LearningPath.php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LearningPath extends Model
{
    protected $fillable = [
        'judul',
        'slug',
        'deskripsi',
        'thumbnail',
        'topic_id',
        'level',
        'durasi_detik',
        'jumlah_course',
        'jumlah_learner',
        'rating',
        'status',
    ];

    protected $casts = [
        'rating' => 'float',
    ];

    // Relasi ke topic
    public function topic()
    {
        return $this->belongsTo(Topic::class);
    }

    // Relasi ke "what you will learn"
    public function whatLearns()
    {
        return $this->hasMany(PathWhatLearn::class);
    }

    // Relasi ke courses dalam path ini (berurutan)
    public function contents()
    {
        return $this->hasMany(PathContent::class)->orderBy('urutan');
    }

    // Relasi ke instruktur yang terlibat
    public function instructors()
    {
        return $this->hasMany(PathInstructor::class);
    }

    // Relasi ke enrollments
    public function enrollments()
    {
        return $this->hasMany(Enrollment::class);
    }
}