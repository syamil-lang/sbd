<?php
// app/Imports/VideoImport.php

namespace App\Imports;

use App\Models\Video;
use App\Models\Course;
use App\Models\Chapter;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithChunkReading;

class VideoImport implements ToCollection, WithHeadingRow, WithChunkReading
{
    protected array $courseMap;
    protected array $chapterMap;

    public function __construct()
    {
        $this->courseMap  = Course::all()->pluck('id', 'kode')->toArray();
        $this->chapterMap = Chapter::all()->pluck('id', 'kode')->toArray();
    }

    public function collection(Collection $rows): void
    {
        $now  = now()->toDateTimeString();
        $data = [];

        foreach ($rows as $row) {
            $courseKode  = trim($row['course_id'] ?? '');
            $chapterKode = trim($row['chapter_id'] ?? '');
            $courseId    = $this->courseMap[$courseKode] ?? null;
            $chapterId   = $this->chapterMap[$chapterKode] ?? null;

            if (!$courseId || !$chapterId) continue;

            $data[] = [
                'kode'         => $row['video_id'],
                'course_id'    => $courseId,
                'chapter_id'   => $chapterId,
                'urutan'       => $row['urutan'] ?? 1,
                'judul'        => $row['judul'],
                'durasi'       => $row['durasi'] ?? null,
                'durasi_detik' => is_numeric($row['durasi_detik'] ?? null)
                                    ? (int) $row['durasi_detik'] : 0,
                'tipe'         => $row['tipe'] ?? 'video',
                'video_url'    => null,
                'is_preview'   => 0,
                'created_at'   => $now,
                'updated_at'   => $now,
            ];

            // Insert per 500 baris sekaligus
            if (count($data) >= 500) {
                DB::table('videos')->upsert($data, ['kode'], [
                    'chapter_id', 'course_id', 'urutan', 'judul',
                    'durasi', 'durasi_detik', 'tipe', 'updated_at'
                ]);
                $data = []; // reset
            }
        }

        // Insert sisa data
        if (!empty($data)) {
            DB::table('videos')->upsert($data, ['kode'], [
                'chapter_id', 'course_id', 'urutan', 'judul',
                'durasi', 'durasi_detik', 'tipe', 'updated_at'
            ]);
        }
    }

    public function chunkSize(): int
    {
        return 1000; // baca 1000 baris sekaligus dari Excel
    }
}