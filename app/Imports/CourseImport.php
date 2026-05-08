<?php
// app/Imports/CourseImport.php

namespace App\Imports;

use App\Models\Course;
use App\Models\Topic;
use Illuminate\Support\Str;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithUpserts;
use Maatwebsite\Excel\Concerns\WithChunkReading;

class CourseImport implements ToModel, WithHeadingRow, WithUpserts, WithChunkReading
{
    protected array $topicMap;

    public function __construct()
    {
        $this->topicMap = Topic::all()->pluck('id', 'kode')->toArray();
    }

    public function model(array $row): ?Course
    {
        $topicKode = trim($row['topic_id'] ?? '');
        $topicId   = $this->topicMap[$topicKode] ?? null;

        if (!$topicId) {
            \Log::warning("Topic tidak ditemukan: '{$topicKode}' untuk course {$row['course_id']}");
            return null;
        }

        // Sanitasi rating — kalau bukan angka 0-5, set 0
        $rating = $row['rating'] ?? 0;
        if (!is_numeric($rating) || $rating > 5 || $rating < 0) {
            $rating = 0;
        }

        // Sanitasi tanggal_rilis
        $tanggalRilis = null;
        try {
            $raw = $row['tanggal_rilis'] ?? null;
            if ($raw && is_numeric($raw)) {
                $tanggalRilis = \Carbon\Carbon::instance(
                    \PhpOffice\PhpSpreadsheet\Shared\Date::excelToDateTimeObject($raw)
                )->toDateString();
            } elseif ($raw) {
                $tanggalRilis = \Carbon\Carbon::parse($raw)->toDateString();
            }
        } catch (\Exception $e) {
            $tanggalRilis = null;
        }

        return new Course([
            'kode'           => $row['course_id'],
            'topic_id'       => $topicId,
            'judul'          => $row['judul'],
            'slug'           => Str::slug($row['judul']),
            'level'          => $row['level'] ?? 'Beginner',
            'durasi'         => $row['durasi'] ?? null,
            'durasi_detik'   => is_numeric($row['durasi_detik'] ?? null)
                                    ? (int) $row['durasi_detik'] : 0,
            'tanggal_rilis'  => $tanggalRilis,
            'rating'         => (float) $rating,
            'jumlah_rating'  => is_numeric($row['jumlah_rating'] ?? null)
                                    ? (int) $row['jumlah_rating'] : 0,
            'jumlah_learner' => is_numeric($row['jumlah_learner'] ?? null)
                                    ? (int) $row['jumlah_learner'] : 0,
            'deskripsi'      => $row['deskripsi'] ?? null,
        ]);
    }

    public function uniqueBy(): string
    {
        return 'kode';
    }

    public function chunkSize(): int
    {
        return 100;
    }
}
