<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;

class PersonalityTypeMapSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $json = Storage::get('data/personality_types.json', JSON_THROW_ON_ERROR);
        $types = json_decode($json, true);

        DB::table('personality_types')->insert($types);
    }
}