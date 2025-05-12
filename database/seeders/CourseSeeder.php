<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Carbon;

class CourseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $json = Storage::get('data/courses.json', JSON_THROW_ON_ERROR);
        $courses = json_decode($json, true);

        $now = Carbon::now();
        foreach ($courses as &$course) {
            $course['created_at'] = $now;
            $course['updated_at'] = $now;
        }
        DB::table('courses')->insert($courses);
    }
}
