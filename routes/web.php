<?php

use Illuminate\Support\Facades\Route;
//in order to use the Conttrollers in roues u need this; 
use App\Http\Controllers\PostController;
use App\Http\Controllers\BuyerController;

use App\Http\Controllers\StudentController;
use App\Http\Controllers\CoursesController;
use App\Http\Controllers\EnrollementController;




Route::get('/', function () {
    return view('pages.home');
})->name('home'); 

Route::get('/student', function () {
    return view('pages.student');
})->name('students');

Route::get('/courses', function () {
    return view('pages.courses');
})->name('courses');

Route::get('/enrollments', function () {
    return view('pages.enrollments');
})->name('enrollments');

Route::get('/about', function () {
    return view('pages.about');
})->name('about'); 

 




Route::resource('posts', PostController::class);
Route::resource('buyer', BuyerController::class);

Route::resource('students', StudentController::class);
// Route::resource('course', CoursesController::class);
 Route::resource('course', CoursesController::class);


Route::resource('enrollment', EnrollementController::class);


