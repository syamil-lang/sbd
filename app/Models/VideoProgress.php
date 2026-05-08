<?php
// app/Models/VideoProgress.php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VideoProgress extends Model
{
    protected $fillable = [
        'user_id',
        'video_id',
        'enrollment_id',
        'detik_terakhir',
        'is_completed',
        'last_watched_at',
    ];

    protected $casts = [
        'is_completed'    => 'boolean',
        'last_watched_at' => 'datetime',
    ];

    // Relasi ke user
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Relasi ke video
    public function video()
    {
        return $this->belongsTo(Video::class);
    }

    // Relasi ke enrollment
    public function enrollment()
    {
        return $this->belongsTo(Enrollment::class);
    }

    // Hitung persentase progress video ini
    public function persentase(): float
    {
        $durasi = $this->video->durasi_detik;
        if ($durasi === 0) return 0;
        return round(($this->detik_terakhir / $durasi) * 100, 2);
    }
}