<?php

use Illuminate\Support\Facades\Route;
use App\Models\Course;

Route::get('/courses', function () {
    return Course::all();
});