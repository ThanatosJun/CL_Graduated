<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Article;

class ArticleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // 這裡你可以指定生成資料的數量，例如生成 50 篇文章
        Article::factory()->count(50)->create();
    }
}
