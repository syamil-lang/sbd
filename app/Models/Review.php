<?php
// app/Models/Review.php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Review extends Model
{
    protected $fillable = [
        'user_id',
        'course_id',
        'enrollment_id',
        'rating',
        'ulasan',
        'is_visible',
    ];

    protected $casts = [
        'is_visible' => 'boolean',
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

    // Relasi ke enrollment
    public function enrollment()
    {
        return $this->belongsTo(Enrollment::class);
    }

    // Scope hanya review yang visible
    public function scopeVisible($query)
    {
        return $query->where('is_visible', true);
    }

    // Scope filter by rating
    public function scopeByRating($query, int $rating)
    {
        return $query->where('rating', $rating);
    }
}