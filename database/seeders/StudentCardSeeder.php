<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Carbon;

class StudentCardSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $json = Storage::get('data/studentcard.json', JSON_THROW_ON_ERROR);
        $cards = json_decode($json, true);

        $now = Carbon::now();
        foreach ($cards as &$card) {
            $card['created_at'] = $now;
            $card['updated_at'] = $now;
        }
        DB::table('student_cards')->insert($cards);
    }
}
