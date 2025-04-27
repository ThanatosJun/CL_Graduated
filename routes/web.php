<?php

use Inertia\Inertia;
use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return Inertia::render('Home');
})->name('home');

Route::inertia('/exhibition', 'Exhibition')->name('exhibition');
Route::inertia('/course', 'Course')->name('course');
Route::inertia('/student-card', 'StudentCard')->name('student-card');
Route::inertia('/comment-wall', 'CommentWall')->name('comment-wall');

// Route::get('/about', function () {
//     return Inertia('About', ['User' => 'Mike']);
// });

Route::inertia('/about','About', ['User' => 'Mike'])->name('about');

Route::middleware('auth')->group(function(){
    Route::inertia('/dashboard', 'Dashboard')->name('dashboard');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});

Route::middleware('guest')->group(function(){
    Route::inertia('/register', 'Auth/Register')->name('register');
    Route::post('/register', [AuthController::class, 'register']);

    Route::inertia('/login', 'Auth/Login')->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});