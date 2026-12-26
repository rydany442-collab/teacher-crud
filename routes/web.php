<?php

use App\Http\Controllers\TeacherController;
use App\Http\Controllers\TeacherControllerController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('cv');
});

Route::resource('teachers', TeacherController::class);
