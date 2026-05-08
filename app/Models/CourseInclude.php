<?php
// app/Models/CourseInclude.php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CourseInclude extends Model
{
    protected $table = 'includes'; // ← tetap pakai tabel "includes"

    protected $fillable = [
        'course_id',
        'item',
    ];

    // Relasi balik ke course
    public function course()
    {
        return $this->belongsTo(Course::class);
    }
}