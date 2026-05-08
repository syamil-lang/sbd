<?php
// database/seeders/DatabaseSeeder.php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Maatwebsite\Excel\Facades\Excel;
use App\Imports\SkillImport;
use App\Imports\InstructorImport;
use App\Imports\CourseImport;
use App\Imports\IncludeImport;
use App\Imports\ChapterImport;
use App\Imports\VideoImport;

class DatabaseSeeder extends Seeder
{
    // database/seeders/DatabaseSeeder.php

        public function run(): void
        {
            $path = storage_path('app/imports/');

            $this->command->info('Importing Skills...');
            Excel::import(new SkillImport, $path . 'skill.xlsx');

            $this->command->info('Importing Instructors...');
            Excel::import(new InstructorImport, $path . 'instructor.xlsx');

            $this->command->info('Seeding Topics...');
            $this->call(TopicSeeder::class);              // ← TAMBAH INI

            $this->command->info('Importing Courses...');
            Excel::import(new CourseImport, $path . 'course.xlsx');

            $this->command->info('Importing Includes...');
            Excel::import(new IncludeImport, $path . 'include.xlsx');

            $this->command->info('Importing Chapters...');
            Excel::import(new ChapterImport, $path . 'chapter.xlsx');

            $this->command->info('Importing Videos...');
            Excel::import(new VideoImport, $path . 'videos.xlsx');

            $this->command->info('Semua data berhasil diimport!');
        }
}