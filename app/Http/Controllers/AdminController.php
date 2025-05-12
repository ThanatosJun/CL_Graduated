<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Comment;
use App\Models\StudentCard;
use Inertia\Inertia;

class AdminController extends Controller
{
    public function index()
    {
        // 取得所有必要資料
        $users = User::select('id', 'name', 'email', 'role', 'fakename')->get();
        $studentCards = StudentCard::select('id', 'name', 'slogan')->get();
        $comments = Comment::select('id', 'nickname', 'content')->get();

        // 傳給 Inertia Vue 頁面
        return Inertia::render('Panel/admin', [
            'users' => $users,
            'studentCards' => $studentCards,
            'comments' => $comments,
        ]);
    }
}
