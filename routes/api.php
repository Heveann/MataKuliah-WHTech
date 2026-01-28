<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CourseController;

Route::middleware('api')->group(function () {
    Route::get('/courses/search', [CourseController::class, 'search']);
});
