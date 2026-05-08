<?php
// app/Models/Skill.php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Skill extends Model
{
    protected $fillable = [
        'kode',
        'nama',
        'slug',
        'is_active',
    ];

    // Relasi ke courses (via pivot)
    public function courses()
    {
        return $this->belongsToMany(Course::class, 'course_skill');
    }

    // Relasi ke users yang punya skill ini
    public function users()
    {
        return $this->belongsToMany(User::class, 'user_skills');
    }
}