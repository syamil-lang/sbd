<?php
// app/Models/PathWhatLearn.php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PathWhatLearn extends Model
{
    protected $fillable = [
        'learning_path_id',
        'poin',
        'urutan',
    ];

    public function learningPath()
    {
        return $this->belongsTo(LearningPath::class);
    }
}