<?php

namespace App\Http\Controllers;
use Inertia\Inertia;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Log;
use Illuminate\Http\Request;


use App\Models\Course;

class CourseController extends Controller
{
    public function index()
    {
        $courses = Course::all();  // 這樣會取得所有課程資料

        return Inertia::render('Course', [
            'courses' => $courses
        ]);
    }

    public function create(Request $request)
    {
        if (!auth()->check() || auth()->user()->role !== 'admin') {
            return back()->with('error', '你沒有權限新增課程');
        }

        $validated = $request->validate([
            'course' => 'required|string|max:255',
            'credit' => 'required|integer|min:0',
            'professor' => 'required|string|max:255',
            'grade' => 'required|string|max:10',
            'slogan' => 'required|string|max:500',
            'content' => 'required|string',
        ]);

        Course::create([
            'course' => $validated['course'],
            'credit' => $validated['credit'],
            'professor' => $validated['professor'],
            'grade' => $validated['grade'],
            'slogan' => $validated['slogan'],
            'content' => $validated['content'],
        ]);

        return redirect()->back()->with('success', '課程已成功新增');
    }

    public function delete($course_id)
    {

        if (!auth()->check() || auth()->user()->role !== 'admin') {
            return back()->with('error', '你沒有權限刪除課程');
        }

        $course = Course::findOrFail($course_id);

        $course->delete();

        return back()->with('success', '文章已刪除');
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'id' => 'required|exists:courses,id',
            'course' => 'required|string|max:255',
            'credit' => 'required|integer|min:0',
            'professor' => 'required|string|max:255',
            'grade' => 'required|string|max:10',
            'slogan' => 'required|string|max:500',
            'content' => 'required|string',
        ]);

        $course = Course::findOrFail($validated['id']);

        $course->update([
            'course' => $validated['course'],
            'credit' => $validated['credit'],
            'professor' => $validated['professor'],
            'grade' => $validated['grade'],
            'slogan' => $validated['slogan'],
            'content' => $validated['content'],
        ]);

        return redirect()->back()->with('success', '課程已成功更新');
    }
}
