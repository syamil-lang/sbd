<?php
// app/Models/PathInstructor.php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PathInstructor extends Model
{
    protected $fillable = [
        'learning_path_id',
        'instructor_id',
    ];

    // Relasi ke learning path
    public function learningPath()
    {
        return $this->belongsTo(LearningPath::class);
    }

    // Relasi ke instructor
    public function instructor()
    {
        return $this->belongsTo(Instructor::class);
    }
}