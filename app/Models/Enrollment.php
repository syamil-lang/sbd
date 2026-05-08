<?php
// app/Models/Enrollment.php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Enrollment extends Model
{
    protected $fillable = [
        'user_id',
        'course_id',
        'learning_path_id',
        'progress',
        'status',
        'enrolled_at',
        'completed_at',
    ];

    protected $casts = [
        'progress'     => 'float',
        'enrolled_at'  => 'datetime',
        'completed_at' => 'datetime',
    ];

    // Relasi ke user
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Relasi ke course
    public function course()
    {
        return $this->belongsTo(Course::class);
    }

    // Relasi ke learning path
    public function learningPath()
    {
        return $this->belongsTo(LearningPath::class);
    }

    // Cek apakah sudah selesai
    public function isCompleted(): bool
    {
        return $this->status === 'completed';
    }
}