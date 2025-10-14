<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\EnrollmentRequst;
use App\Models\Course;
use App\Models\CourseDetail;
use App\Models\User;
use App\Models\Enrollment;
use App\Models\Student;
use App\Models\Instructor;
use App\Models\Category;
use Illuminate\Support\Facades\Auth;


class FrontendController extends Controller
{
    function home() {
        $feature_course=\App\Models\Course::all();
        return view ('home',compact('feature_course'));
    }

    function about() {
        return view ('about');
    }
    function courses() {
        $courses = \App\Models\Course::where('status', 'active')->get();
        $feature_course = \App\Models\Course::all(); // Add this line
        return view('courses', compact('courses', 'feature_course')); // Add feature_course to compact
    }

    public function course_details($id)
    {
        $course = \App\Models\Course::findOrFail($id);
        return view('course_details', compact('course'));
    }

    
    function enrollment_request($course_id) {
        $course=\App\Models\Course::find($course_id);
        if(!$course){
            return redirect()->back()->with('error','Course not found');
        }
        $existingRequest=EnrollmentRequst::where('course_id', $course_id)
            ->where('student_id', Auth::guard('student')->id())
            ->first();
        if($existingRequest){
            return redirect()->back()->with('error','You have already requested enrollment for this course.');
        }

        $existingEnrollment=Enrollment::where('course_id', $course_id)
            ->where('student_id', Auth::guard('student')->id())
            ->first();
        if($existingEnrollment){
            return redirect()->back()->with('error','You are already enrolled in this course.');
        }
        return view ('enrollment_request',compact('course'));
    }

    function enrollment_request_store(Request $request) {
        $request->validate([
            'course_id' => 'required|exists:courses,id',
        ]);
        $request->merge(['student_id' => Auth::guard('student')->id()]);
         $request->merge(['request_date' => now()]);

        EnrollmentRequst::create($request->all());

        return redirect()->back()->with('success', 'Enrollment request submitted successfully. We will contact you soon.');
    }
}


