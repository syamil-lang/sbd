<?php
// app/Imports/InstructorImport.php

namespace App\Imports;

use App\Models\Instructor;
use App\Models\User;
use Illuminate\Support\Str;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithUpserts;

class InstructorImport implements ToModel, WithHeadingRow, WithUpserts
{
    public function model(array $row): Instructor
    {
        // Auto-buat user juga kalau belum ada
        $user = User::firstOrCreate(
            ['email' => Str::slug($row['instructor']) . '@placeholder.com'],
            [
                'name'     => $row['instructor'],
                'password' => bcrypt('password123'),
                'role'     => 'instructor',
            ]
        );

        return new Instructor([
            'user_id' => $user->id,
            'kode'    => $row['instructor_id'],
            'nama'    => $row['instructor'],
            'slug'    => Str::slug($row['instructor']),
        ]);
    }

    public function uniqueBy(): string
    {
        return 'kode';
    }
}
