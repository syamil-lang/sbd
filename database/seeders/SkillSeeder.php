<?php
// database/seeders/SkillSeeder.php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use App\Models\Skill;

class SkillSeeder extends Seeder
{
    public function run(): void
    {
        $skills = [
            ['kode' => 'SKL-0001', 'nama' => '.NET Framework'],
            ['kode' => 'SKL-0002', 'nama' => '2D Animation'],
            ['kode' => 'SKL-0003', 'nama' => '2D CAD Drawing'],
            // ... dst, copy dari skill.xlsx
        ];

        foreach ($skills as $skill) {
            Skill::create([
                'kode' => $skill['kode'],
                'nama' => $skill['nama'],
                'slug' => Str::slug($skill['nama']),
            ]);
        }
    }
}