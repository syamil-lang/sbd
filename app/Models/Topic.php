<?php
// app/Models/Topic.php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Topic extends Model
{
    protected $fillable = [
        'kode',
        'nama',
        'kategori',
        'slug',
        'deskripsi',
        'icon',
        'is_active',
    ];

    // Relasi: 1 topic punya banyak course
    public function courses()
    {
        return $this->hasMany(Course::class);
    }
}