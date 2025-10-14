<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\CourseScheduleController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\EnrollmentController;
use App\Http\Controllers\EnrollmentRequstController;
use App\Http\Controllers\CourseDetailController;
use App\Models\Enrollment;
use App\Http\Controllers\FrontendController as Front;

//Student panel
use App\Http\Controllers\Student\StudentAuthController;
use App\Http\Controllers\Student\StudentCourseController;

/*
|--------------------------------------------------------------------------
| Frontend Routes
|--------------------------------------------------------------------------
*/
Route::get('/', [Front::class, 'home'])->name('welcome');
Route::get('/about', [Front::class, 'about'])->name('about');
Route::get('/courses', [Front::class, 'courses'])->name('courses');

// Single course details page (frontend)
Route::get('/course_details/{id}', [Front::class, 'course_details'])->name('course.detail');


// Enrollment Request (frontend)
Route::get('/front_enrollment_request/{course_id}', [Front::class, 'enrollment_request'])->name('front.enrollment_request');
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

// Resource Controllers (Backend CRUD)
Route::resource('category', CategoryController::class);
Route::resource('course', CourseController::class);
Route::resource('course_schedules', CourseScheduleController::class);
Route::resource('user', UserController::class);
Route::resource('enrollment', EnrollmentController::class);
Route::resource('enrollment_request', EnrollmentRequstController::class);
Route::resource('course_detail', CourseDetailController::class);
Route::resource('payment', App\Http\Controllers\PaymentController::class);

//student panel routes
Route::prefix('student_panel')->name('student_panel.')->group(function(){
    Route::get('/register', [StudentAuthController::class, 'register'])->name('register');
    Route::post('/store-register', [StudentAuthController::class, 'storeRegister'])->name('store.register');
    Route::get('/login', [StudentAuthController::class, 'login'])->name('login');
    Route::post('/check-login', [StudentAuthController::class, 'checkLogin'])->name('check.login');
    Route::get('/dashboard', [StudentAuthController::class, 'dashboard'])->name('dashboard');

    Route::middleware('auth:student')->group(function(){
        Route::get('/dashboard', [StudentAuthController::class, 'dashboard'])->name('dashboard');
        Route::get('/logout', [StudentAuthController::class, 'logout'])->name('logout');

        //student courses
        Route::get('/my-courses', [StudentCourseController::class, 'index'])->name('my.courses');
    });

});

