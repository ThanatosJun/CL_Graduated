<?php

namespace App\Http\Controllers;

use Inertia\Inertia;
use App\Models\Article;
use Illuminate\Http\Request;

class ArticleController extends Controller
{
    public function index()
    {
        $articles = Article::all()->map(fn ($a) => [
            'id' => $a->id,
            'title' => $a->title,
            'writer' => $a->writer,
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
                'writer' => $article->writer,
                'category' => $article->category,
                'content' => $article->content,
            ],
        ]);
    }

    public function create(Request $request)
    {
        if (!auth()->check() || auth()->user()->role !== 'admin') {
            return back()->with('error', '你沒有權限新增文章');
        }

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'writer' => 'required|string|max:100',
            'category' => 'required|string|max:20000',
            'content' => 'required|string',
        ]);

        Article::create([
            'title' => $validated['title'],
            'writer' => $validated['writer'],
            'category' => $validated['category'],
            'content' => $validated['content'],
        ]);

        return redirect()->back()->with('success', '文章已成功新增');
    }

    public function delete($article_id)
    {

        if (!auth()->check() || auth()->user()->role !== 'admin') {
            return back()->with('error', '你沒有權限刪除文章');
        }

        $article = Article::findOrFail($article_id);

        $article->delete();

        return back()->with('success', '文章已刪除');
    }

    public function update(Request $request)
    {
        if (!auth()->check() || auth()->user()->role !== 'admin') {
            return back()->with('error', '你沒有權限更改此文章');
        }

        $validated = $request->validate([
            'id' => 'required|exists:articles,id',
            'title' => 'required|string|max:255',
            'writer' => 'required|string|max:100',
            'category' => 'required|string|max:20000',
            'content' => 'required|string',
        ]);
        $article = Article::findOrFail($validated['id']);

        $article->update([
            'title' => $validated['title'],
            'writer' => $validated['writer'],
            'category' => $validated['category'],
            'content' => $validated['content'],
        ]);

        return redirect()->back()->with('success', '文章已成功更新');
    }
}

