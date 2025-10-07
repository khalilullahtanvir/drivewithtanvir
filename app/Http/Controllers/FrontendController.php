<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\EnrollmentRequst;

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
        return view ('courses');
    }
    
    function enrollment_request($course_id) {
        $course=\App\Models\Course::find($course_id);
        if(!$course){
            return redirect()->back()->with('error','Course not found');
        }
        return view ('enrollment_request',compact('course'));
    }

    function enrollment_request_store(Request $request) {
        $request->validate([
            'course_id' => 'required|exists:courses,id',
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'required|string|max:20',
            'address' => 'nullable|string|max:500',
        ]);

        EnrollmentRequst::create($request->all());

        return redirect()->back()->with('success', 'Enrollment request submitted successfully. We will contact you soon.');
    }
}
