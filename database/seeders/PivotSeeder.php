<?php
// database/seeders/PivotSeeder.php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\Course;
use App\Models\Instructor;
use App\Models\Skill;

class PivotSeeder extends Seeder
{
    public function run(): void
    {
        // Cache semua ID
        $courseMap    = Course::all()->pluck('id', 'kode')->toArray();
        $instructorMap = Instructor::all()->pluck('id', 'kode')->toArray();
        $skillMap     = Skill::all()->pluck('id', 'kode')->toArray();

        $now = now()->toDateTimeString();

        // ── COURSE INSTRUCTOR ──────────────────────────────────────
        echo "Seeding course_instructor...\n";
        DB::table('course_instructor')->truncate();

        $instData = [];
        $seen     = [];

        foreach ($courseMap as $kode => $courseId) {
            $suffix = substr($kode, -1);
            $allInst = array_keys($instructorMap);
            $n       = count($allInst);

            if ($suffix === 'T') {
                $pool = array_slice($allInst, 0, intval($n / 3));
            } elseif ($suffix === 'B') {
                $pool = array_slice($allInst, intval($n / 3), intval($n / 3));
            } else {
                $pool = array_slice($allInst, intval(2 * $n / 3));
            }

            if (empty($pool)) $pool = $allInst;

            $hash  = crc32($kode);
            $idx1  = abs($hash) % count($pool);
            $idx2  = abs($hash + 1) % count($pool);

            $inst1Kode = $pool[$idx1];
            $inst2Kode = $pool[$idx2 === $idx1 ? ($idx1 + 1) % count($pool) : $idx2];

            foreach ([[$inst1Kode, true], [$inst2Kode, false]] as [$instKode, $isPrimary]) {
                $instId = $instructorMap[$instKode] ?? null;
                if (!$instId) continue;
                $key = "{$courseId}-{$instId}";
                if (isset($seen[$key])) continue;
                $seen[$key] = true;

                $instData[] = [
                    'course_id'     => $courseId,
                    'instructor_id' => $instId,
                    'is_primary'    => $isPrimary ? 1 : 0,
                    'created_at'    => $now,
                    'updated_at'    => $now,
                ];

                if (count($instData) >= 500) {
                    DB::table('course_instructor')->insert($instData);
                    $instData = [];
                }
            }
        }
        if (!empty($instData)) {
            DB::table('course_instructor')->insert($instData);
        }
        echo "course_instructor done: " . DB::table('course_instructor')->count() . " rows\n";

        // ── COURSE SKILL ───────────────────────────────────────────
        echo "Seeding course_skill...\n";
        DB::table('course_skill')->truncate();

        $skillData = [];
        $seenSkill = [];
        $allSkills = array_keys($skillMap);
        $ns        = count($allSkills);

        foreach ($courseMap as $kode => $courseId) {
            $suffix = substr($kode, -1);

            if ($suffix === 'T') {
                $pool = array_slice($allSkills, 0, intval($ns / 3));
            } elseif ($suffix === 'B') {
                $pool = array_slice($allSkills, intval($ns / 3), intval($ns / 3));
            } else {
                $pool = array_slice($allSkills, intval(2 * $ns / 3));
            }

            if (empty($pool)) $pool = $allSkills;

            $hash = crc32($kode);
            for ($i = 0; $i < 4; $i++) {
                $idx       = abs($hash + $i * 7) % count($pool);
                $skillKode = $pool[$idx];
                $skillId   = $skillMap[$skillKode] ?? null;
                if (!$skillId) continue;

                $key = "{$courseId}-{$skillId}";
                if (isset($seenSkill[$key])) continue;
                $seenSkill[$key] = true;

                $skillData[] = [
                    'course_id'  => $courseId,
                    'skill_id'   => $skillId,
                    'created_at' => $now,
                    'updated_at' => $now,
                ];

                if (count($skillData) >= 500) {
                    DB::table('course_skill')->insert($skillData);
                    $skillData = [];
                }
            }
        }
        if (!empty($skillData)) {
            DB::table('course_skill')->insert($skillData);
        }
        echo "course_skill done: " . DB::table('course_skill')->count() . " rows\n";
    }
}
