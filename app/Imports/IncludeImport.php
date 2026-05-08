<?php
// app/Imports/IncludeImport.php

namespace App\Imports;

use App\Models\CourseInclude;
use App\Models\Course;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithChunkReading;

class IncludeImport implements ToModel, WithHeadingRow, WithChunkReading
{
    protected array $courseMap;

    public function __construct()
    {
        // Cache semua courses — key: kode, value: id
        $this->courseMap = Course::all()->pluck('id', 'kode')->toArray();
    }

    public function model(array $row): ?CourseInclude
    {
        $courseKode = trim($row['course_id'] ?? '');
        $courseId   = $this->courseMap[$courseKode] ?? null;

        if (!$courseId) {
            \Log::warning("Course tidak ditemukan: '{$courseKode}' untuk include");
            return null;
        }

        return new CourseInclude([
            'course_id' => $courseId,   // ← pakai course_id, bukan course_kode
            'item'      => $row['item'],
        ]);
    }

    public function chunkSize(): int
    {
        return 100;
    }
}