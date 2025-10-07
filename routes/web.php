<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\CourseScheduleController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\EnrollmentController;
use App\Http\Controllers\EnrollmentRequstController;
use App\Http\Controllers\FrontendController as Front;
use Illuminate\Support\Facades\Auth;

/*
|--------------------------------------------------------------------------
| Frontend Routes
|--------------------------------------------------------------------------
*/
Route::get('/', [Front::class, 'home'])->name('welcome');
Route::get('/about', [Front::class, 'about'])->name('about');
Route::get('/courses', [Front::class, 'courses'])->name('courses');

Route::get('/enrollment_request/{course_id}', [Front::class, 'enrollment_request'])->name('enrollment_request');
Route::post('/enrollment_request_store', [Front::class, 'enrollment_request_store'])->name('enrollment_request_store');

/*
|--------------------------------------------------------------------------
| Authentication Routes
|--------------------------------------------------------------------------
*/
Auth::routes();

/*
|--------------------------------------------------------------------------
| Backend / Dashboard Routes
|--------------------------------------------------------------------------
*/
Route::get('/dashboard', [App\Http\Controllers\DashboardController::class, 'index'])->name('dashboard');

// Resource Controllers (CRUD)
Route::resource('category', CategoryController::class);
Route::resource('course', CourseController::class);
Route::resource('course_schedules', CourseScheduleController::class);
Route::resource('user', UserController::class);
Route::resource('enrollment', EnrollmentController::class);
Route::resource('enrollment_request', EnrollmentRequstController::class);

