<?php

namespace App\Http\Controllers;

use App\Models\Enrollment;
use Illuminate\Http\Request;
use App\Models\Course;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class EnrollmentController extends Controller
{
    public function index()
    {
        $enrollments = Enrollment::all();
        return view('backend.enrollment.index', compact('enrollments'));
    }

   public function create()
    {
        $students = User::where('user_type', 'student')->get();
        $courses = Course::all();

        return view('enrollment.create', compact('students', 'courses'));
    }


    public function store(Request $request)
    {
        $request->validate([
            'student_name' => 'required',
            'course_name' => 'required',
            'enroll_date' => 'required|date',
        ]);

        Enrollment::create($request->all());

        return redirect()->route('enrollment.index')
                         ->with('success', 'Enrollment added successfully.');
    }

   public function edit($id)
{
    $enrollment = Enrollment::findOrFail($id);
    $courses = Course::all(); // Assuming you have a Course model
    return view('backend.enrollment.edit', compact('enrollment', 'courses'));

}

  public function update(Request $request, $id)
{
    $request->validate([
        'student_id' => 'required|exists:users,id',
        'course_id' => 'required|exists:courses,id',
        'enrollment_date' => 'required|date',
        'status' => 'required|in:pending,approved,completed,cancelled',
        'payment_method' => 'nullable|string',
        'amount_paid' => 'nullable|numeric|min:0',
        'transaction_id' => 'nullable|string',
        'notes' => 'nullable|string',
    ]);

    $enrollment = Enrollment::findOrFail($id);
    $enrollment->update($request->all());

    return redirect()->route('enrollment.index')
                     ->with('success', 'Enrollment updated successfully.');
}
    public function destroy($id)
    {
        $enrollment = Enrollment::findOrFail($id);
        $enrollment->delete();

        return redirect()->route('enrollment.index')
                         ->with('success', 'Enrollment deleted successfully.');
    }

public function show($id)
{
    $enrollment = Enrollment::with(['student', 'course'])->findOrFail($id);
    return view('enrollment.show', compact('enrollment'));
}
// app/Http/Controllers/EnrollmentController.php এ যোগ করুন
public function enrollmentRequest($courseId)
{
    $course = Course::findOrFail($courseId);
    
    // যদি ইউজার লগইন করা থাকে, সরাসরি এনরোলমেন্ট পেজে নিয়ে যান
    if (Auth::check()) {
        return redirect()->route('frontend.enrollments.create', ['course_id' => $courseId]);
    }
    
    // অন্যথায়, লগইন পেজে রিডাইরেক্ট করুন
    return redirect()->route('login')->with('course_id', $courseId);
}
}
