<?php
// app/Models/Instructor.php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Instructor extends Model
{
    protected $fillable = [
        'user_id',
        'kode',
        'nama',
        'slug',
        'headline',
        'bio',
        'foto',
        'website',
        'linkedin_url',
        'twitter_url',
        'jumlah_learner',
        'jumlah_course',
        'rating',
        'is_active',
    ];

    // Relasi ke tabel users
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Relasi ke tabel courses (via pivot)
    public function courses()
    {
        return $this->belongsToMany(Course::class, 'course_instructor');
    }
}