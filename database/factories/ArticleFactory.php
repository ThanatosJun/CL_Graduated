<?php

namespace Database\Factories;

use App\Models\Article;
use Illuminate\Database\Eloquent\Factories\Factory;

class ArticleFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = Article::class;

    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        return [
            'title' => $this->faker->sentence, // 隨機標題
            'writer' => $this->faker->name,    // 隨機作者名
            'category' => $this->faker->randomElement(['現代文學', '古典文學']), // 隨機選擇分類
            'content' => $this->faker->paragraph(5), // 隨機生成段落
        ];
    }
}
