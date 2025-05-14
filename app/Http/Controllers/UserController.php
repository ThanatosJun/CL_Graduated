<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Hash;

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
        // Check authentication and authorization
        if (!auth()->check() || auth()->user()->role !== 'admin') {
            return back()->with('error', '你沒有權限更改此資料');
        }
        // Validate request data
        $validated = $request->validate([
            'id' => ['required', 'exists:users,id'],
            'avatar' => ['file', 'nullable', 'image', 'max:2048'], // Increased max size, added image validation
            'role' => ['required', 'in:admin,student,normal,visitor'],
            'name' => ['required', 'string', 'max:255'],
            'fakename' => ['nullable', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users')->ignore($request->id)],
            'password' => ['nullable', 'min:6'], // Removed 'confirmed' if not using password_confirmation
        ]);

        // Initialize data array first
        $data = [
            'role' => $request->role,
            'name' => $request->name,
            'fakename' => $request->fakename,
            'email' => $request->email,
        ];

        $user = User::findOrFail($request->id);
        // Handle avatar upload if present
        if ($request->hasFile('avatar')) {
            // Get the user to check if they already have an avatar
            
            // Delete old avatar if it exists and is not the default one
            if ($user->avatar && !str_contains($user->avatar, 'default.png')) {
                Storage::disk('public')->delete($user->avatar);
            }
            
            // Store new avatar
            $data['avatar'] = Storage::disk('public')->put('avatars', $request->file('avatar'));
        }

        // Handle password if provided
        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password); // Hash the password
        }

        // Update user
        $user->update($data);

        return back()->with('success', '使用者已更新');
    }
}
