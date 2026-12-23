<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\AuthController;

// Public routes
Route::get('/', function () {
    return redirect()->route('students.index');
});

// Guest routes
Route::middleware('guest')->group(function () {

    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);

    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);

});

// Protected routes
Route::middleware('auth')->group(function () {

    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Student data route
    Route::get('/students/data', [StudentController::class, 'data'])
        ->name('students.data');

    // Course search route
    Route::get('/courses/search', [CourseController::class, 'search'])
        ->name('courses.search');

    // Resource routes
    Route::resource('students', StudentController::class);
    Route::resource('courses', CourseController::class);

});
