<?php
// app/Models/Certificate.php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Certificate extends Model
{
    protected $fillable = [
        'nomor_sertifikat',
        'user_id',
        'course_id',
        'learning_path_id',
        'enrollment_id',
        'nama_user',
        'judul_course',
        'issued_at',
        'file_path',
        'verify_url',
    ];

    protected $casts = [
        'issued_at' => 'datetime',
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

    // Relasi ke enrollment
    public function enrollment()
    {
        return $this->belongsTo(Enrollment::class);
    }

    // Generate nomor sertifikat otomatis
    public static function generateNomor(): string
    {
        $tahun = now()->format('Y');
        $unik  = strtoupper(Str::random(8));
        return "CERT-{$tahun}-{$unik}";
    }
}