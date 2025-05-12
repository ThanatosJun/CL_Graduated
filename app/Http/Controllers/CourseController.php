<?php

namespace App\Http\Controllers;
use Inertia\Inertia;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Log;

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
}
