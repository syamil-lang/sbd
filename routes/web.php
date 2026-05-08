<?php
// routes/web.php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Instructor\InstructorController;

// Homepage
Route::get('/', [HomeController::class, 'index'])->name('home');

// Courses
Route::get('/courses', [CourseController::class, 'index'])->name('courses.index');
Route::get('/courses/{course:slug}', [CourseController::class, 'show'])->name('courses.show');

// Semua user yang sudah login
Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Admin only
Route::middleware(['auth', 'role:admin'])
     ->prefix('admin')
     ->name('admin.')
     ->group(function () {
         Route::get('/dashboard', [AdminController::class, 'index'])->name('dashboard');
     });

// Instructor only
Route::middleware(['auth', 'role:instructor'])
     ->prefix('instructor')
     ->name('instructor.')
     ->group(function () {
         Route::get('/dashboard', [InstructorController::class, 'index'])->name('dashboard');
     });

// Learner only
Route::middleware(['auth', 'role:learner'])
     ->prefix('my-learning')
     ->name('learner.')
     ->group(function () {
         Route::get('/', [DashboardController::class, 'myLearning'])->name('index');
     });

require __DIR__.'/auth.php';
