<?php
// app/Imports/SkillImport.php

namespace App\Imports;

use App\Models\Skill;
use Illuminate\Support\Str;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithUpserts;

class SkillImport implements ToModel, WithHeadingRow, WithUpserts
{
    public function model(array $row): Skill
    {
        return new Skill([
            'kode' => $row['skill_id'],
            'nama' => $row['skill'],
            'slug' => Str::slug($row['skill']),
        ]);
    }

    // Kalau data sudah ada, update — jangan duplikat
    public function uniqueBy(): string
    {
        return 'kode';
    }
}
