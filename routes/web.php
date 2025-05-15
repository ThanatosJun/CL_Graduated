<?php

use Inertia\Inertia;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ArticleController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\StudentCardController;
use Illuminate\Support\Facades\Route;
use App\Http\Middleware\IsAdmin;

Route::get('/', function () {
    return Inertia::render('Home');
})->name('home');

Route::inertia('/exhibition', 'Exhibition')->name('exhibition');
Route::get('/course', [CourseController::class, 'index'])->name('course');
Route::get('/student-card', [StudentCardController::class, 'index'])->name('student-card');
Route::get('/comment-wall', [CommentController::class, 'index'])->name('comment-wall');
Route::get('/article', [ArticleController::class, 'index'])->name('article');
Route::get('/article/{id}', [ArticleController::class, 'show'])->name('articles.show');

Route::middleware('auth')->group(function(){
    Route::inertia('/dashboard', 'Dashboard')->name('dashboard');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::post('/comment-wall', [CommentController::class, 'create'])->name('comment-wall.create');
});

Route::middleware(['auth', IsAdmin::class])->group(function () {
    Route::get('/panel', [AdminController::class, 'index'])->name('panel');
    Route::inertia('/panel/user', 'Panel/NewUserCreate')->name('ad.user');
    Route::post('/panel/user', [UserController::class, 'create'])->name('user.create');
    Route::delete('/panel/user/{user_id}', [UserController::class, 'delete'])->name('user.delete');
    Route::put('/panel/user', [UserController::class, 'update'])->name('user.update');

    Route::inertia('/panel/course', 'Panel/NewCourseCreate')->name('ad.course');
    Route::post('/panel/course', [CourseController::class, 'create'])->name('course.create');
    Route::delete('/panel/course/{course_id}', [CourseController::class, 'delete'])->name('course.delete');
    Route::put('/panel/course', [CourseController::class, 'update'])->name('course.update');

    Route::inertia('/panel/article', 'Panel/NewArticleCreate')->name('ad.article');
    Route::post('/panel/article', [ArticleController::class, 'create'])->name('article.create');
    Route::delete('/panel/article/{article_id}', [ArticleController::class, 'delete'])->name('article.delete');
    Route::put('/panel/article', [ArticleController::class, 'update'])->name('article.update');

    Route::inertia('/panel/student-card', 'Panel/NewStudentCardCreate')->name('ad.student-card');
    Route::post('/panel/student-card', [StudentCardController::class, 'create'])->name('student-card.create');
    Route::delete('/panel/student-card/{card_id}', [StudentCardController::class, 'delete'])->name('student-card.delete');
    Route::put('/panel/student-card', [StudentCardController::class, 'update'])->name('student-card.update');

    Route::delete('/panel/comment/{comment_id}', [CommentController::class, 'delete'])->name('comment.delete');
    Route::put('/panel/comment', [CommentController::class, 'update'])->name('comment.update');
});

Route::middleware('guest')->group(function(){
    Route::inertia('/register', 'Auth/Register')->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.create');

    Route::inertia('/login', 'Auth/Login')->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.in');
    Route::get('/login/vist', [AuthController::class, 'vist'])->name('login.vist');
});