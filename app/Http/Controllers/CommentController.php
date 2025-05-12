<?php

namespace App\Http\Controllers;

use Inertia\Inertia;
use Illuminate\Http\Request;

use App\Models\Comment;

class CommentController extends Controller
{
    public function index()
    {
        $comments = Comment::latest('updated_at')->get();
        return Inertia::render('CommentWall', [
            'comments' => $comments,
        ]);
    }

    // Create a new comment
    public function create(Request $request)
    {
        $request->validate([
            'content' => 'required|string|max:500',
            'nickname' => 'required|string|max:50',
        ]);

        $comment = new Comment();
        // auth()->loginUsingId(1);
        $comment->commentor_id = auth()->id();
        $comment->nickname = $request->input('nickname');
        $comment->content = $request->input('content');
        $comment->save();

        return redirect()->route('comment-wall')->with('success', '留言已更新');
    }

    public function delete($comment_id)
    {
        $comment = Comment::findOrFail($comment_id);

        if (!auth()->check() || auth()->user()->role !== 'admin') {
            return back()->with('error', '你沒有權限刪除留言');
        }

        $comment->delete();

        return back()->with('success', '留言已刪除');
    }

    public function update(Request $request)
    {
        $request->validate([
            'nickname' => 'required|string|max:255',
            'content' => 'required|string',
        ]);

        $comment = Comment::findOrFail($request->input('id'));
        $comment->update([
            'nickname' => $request->input('nickname'),
            'content' => $request->input('content'),
        ]);

        return redirect()->back()->with('success', '留言已更新');
    }
}
