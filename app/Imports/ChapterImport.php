<?php
// app/Imports/ChapterImport.php

namespace App\Imports;

use App\Models\Chapter;
use App\Models\Course;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithUpserts;
use Maatwebsite\Excel\Concerns\WithChunkReading;

class ChapterImport implements ToModel, WithHeadingRow, WithUpserts, WithChunkReading
{
    protected array $courseMap;

    public function __construct()
    {
        $this->courseMap = Course::all()->pluck('id', 'kode')->toArray();
    }

    public function model(array $row): ?Chapter
    {
        $courseKode = trim($row['course_id'] ?? '');
        $courseId   = $this->courseMap[$courseKode] ?? null;

        if (!$courseId) {
            \Log::warning("Course tidak ditemukan: '{$courseKode}' untuk chapter {$row['chapter_id']}");
            return null;
        }

        return new Chapter([
            'kode'         => $row['chapter_id'],
            'course_id'    => $courseId,        // ← pakai course_id
            'urutan'       => $row['urutan'],
            'judul'        => $row['judul'],
            'jumlah_video' => is_numeric($row['jumlah_video'] ?? null)
                                ? (int) $row['jumlah_video'] : 0,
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