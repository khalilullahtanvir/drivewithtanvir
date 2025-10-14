<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Enrollment;
use App\Models\Course;
use Illuminate\Support\Facades\Auth;

class StudentCourseController extends Controller
{
    public function index(){
        $student_id = Auth::guard('student')->id();
        $enrollments = Enrollment::with('course')
            ->where('student_id', $student_id)
            ->get()->pluck('course_id')->toArray();
        $courses = Course::whereIn('id', $enrollments)->get();
        return view('student_panel.courses.index', compact('courses'));
    }
}