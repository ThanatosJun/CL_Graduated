<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;

class UserController extends Controller
{
    public function delete($user_id)
    {
        $user = User::findOrFail($user_id);

        if (!auth()->check() || auth()->user()->role !== 'admin') {
            return back()->with('error', '你沒有權限刪除這則留言');
        }

        if (auth()->id() == $user->id) {
            return back()->with('error', '你不能刪除自己的帳號');
        }

        $user->delete();

        return back()->with('success', '使用者已刪除');
    }

    public function update(Request $request)
    {
        if (!auth()->check() || auth()->user()->role !== 'admin') {
            return back()->with('error', '你沒有權限更改此資料');
        }

        $user = User::findOrFail($request->id);

        $user->update([
            'name' => $request->name,
            'email' => $request->email,
        ]);

        return redirect()->back()->with('success', '使用者已更新');
    }
}
