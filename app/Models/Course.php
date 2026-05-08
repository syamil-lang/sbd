<?php
// app/Models/Course.php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Course extends Model
{
    protected $fillable = [
        'kode',
        'topic_id',
        'judul',
        'slug',
        'level',
        'durasi',
        'durasi_detik',
        'tanggal_rilis',
        'rating',
        'jumlah_rating',
        'jumlah_learner',
        'deskripsi',
        'thumbnail',
        'status',
    ];

    protected $casts = [
        'tanggal_rilis' => 'date',
        'rating'        => 'float',
    ];

    // Relasi ke topic
    public function topic()
    {
        return $this->belongsTo(Topic::class);
    }

    // Relasi ke instructors (via pivot)
    public function instructors()
    {
        return $this->belongsToMany(Instructor::class, 'course_instructor');
    }

    // Relasi ke skills (via pivot)
    public function skills()
    {
        return $this->belongsToMany(Skill::class, 'course_skill');
    }

    // Relasi ke includes/fasilitas
    public function includes()
    {
    return $this->hasMany(CourseInclude::class); // ← BENAR
    }

    // Relasi ke chapters
    public function chapters()
    {
        return $this->hasMany(Chapter::class)->orderBy('urutan');
    }

    // Relasi ke enrollments
    public function enrollments()
    {
        return $this->hasMany(Enrollment::class);
    }

    // Relasi ke reviews
    public function reviews()
    {
        return $this->hasMany(Review::class);
    }
    // app/Models/Course.php

    public function updateRating(): void
    {
        $avg = $this->reviews()->visible()->avg('rating');
        $count = $this->reviews()->visible()->count();

        $this->update([
            'rating'        => round($avg, 1),
            'jumlah_rating' => $count,
        ]);
    }
}