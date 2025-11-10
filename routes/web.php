<?php

use App\Http\Controllers\CareerController;
use App\Http\Controllers\StudentController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('students.index');
});
Route::resource('careers', CareerController::class);
Route::resource('students', StudentController::class);
