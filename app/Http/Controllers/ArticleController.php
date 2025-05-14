<?php

namespace App\Http\Controllers;

use Inertia\Inertia;
use App\Models\Article;

class ArticleController extends Controller
{
    public function index()
    {
        $articles = Article::all()->map(fn ($a) => [
            'id' => $a->id,
            'title' => $a->title,
            'category' => $a->category,
            'content' => \Str::limit(strip_tags($a->content), 100),
        ]);

        return Inertia::render('Article', [
            'articles' => $articles,
        ]);
    }

    public function show($id)
    {
        $article = Article::findOrFail($id);

        return Inertia::render('ArticleDetail', [
            'article' => [
                'id' => $article->id,
                'title' => $article->title,
                'category' => $article->category,
                'content' => $article->content,
            ],
        ]);
    }
}

