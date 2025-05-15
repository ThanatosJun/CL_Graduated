<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Article;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Carbon;

class ArticleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run(): void
    {
        $json = Storage::get('data/articles.json', JSON_THROW_ON_ERROR);
        $articles = json_decode($json, true);

        $now = Carbon::now();
        foreach ($articles as &$article) {
            $article['created_at'] = $now;
            $article['updated_at'] = $now;
        }
        DB::table('articles')->insert($articles);
    }
}
