<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Course;
use App\Models\Article;
use App\Models\StudentCard;
use App\Models\Comment;
use Inertia\Inertia;

class AdminController extends Controller
{
    public function index()
    {
        // 取得所有必要資料
        $users = User::select('id', 'name', 'email', 'role', 'fakename','avatar')->get();
        $courses = Course::all();
        $articles = Article::all();
        $studentCards = StudentCard::select('id','personality_type_id', 'name', 'slogan', 'picture')->get();
        $comments = Comment::select('id', 'nickname', 'content', 'created_at')->get();

        // 傳給 Inertia Vue 頁面
        return Inertia::render('Panel/admin', [
            'users' => $users,
            'courses' => $courses,
            'articles' => $articles,
            'studentCards' => $studentCards,
            'comments' => $comments,
        ]);
    }
}
