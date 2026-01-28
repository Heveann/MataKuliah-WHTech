<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CourseController;

Route::get('/', [CourseController::class, 'index'])->name('courses.index');
Route::get('/courses', [CourseController::class, 'index'])->name('courses.index');
