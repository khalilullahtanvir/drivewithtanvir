<?php

namespace App\Http\Controllers;

use App\Models\Enrollment;
use Illuminate\Http\Request;
use App\Models\Course;
use App\Models\User;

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

    return view('enrollments.create', compact('students', 'courses'));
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
}
