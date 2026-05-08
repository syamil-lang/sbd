<?php
// app/Models/PathContent.php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PathContent extends Model
{
    protected $fillable = [
        'learning_path_id',
        'course_id',
        'urutan',
    ];

    // Relasi ke learning path
    public function learningPath()
    {
        return $this->belongsTo(LearningPath::class);
    }

    // Relasi ke course
    public function course()
    {
        return $this->belongsTo(Course::class);
    }
}