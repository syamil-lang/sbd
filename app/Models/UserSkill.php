<?php
// app/Models/UserSkill.php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserSkill extends Model
{
    protected $fillable = [
        'user_id',
        'skill_id',
        'course_id',
        'certificate_id',
        'obtained_at',
    ];

    protected $casts = [
        'obtained_at' => 'datetime',
    ];

    // Relasi ke user
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Relasi ke skill
    public function skill()
    {
        return $this->belongsTo(Skill::class);
    }

    // Relasi ke course
    public function course()
    {
        return $this->belongsTo(Course::class);
    }

    // Relasi ke certificate
    public function certificate()
    {
        return $this->belongsTo(Certificate::class);
    }
}