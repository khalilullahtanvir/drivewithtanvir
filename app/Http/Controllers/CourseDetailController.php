<?php
namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\CourseDetail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class CourseDetailController extends Controller
{
    public function index()
    {
        $course_details = CourseDetail::with('course')->get();
        return view('backend.course_detail.index', compact('course_details'));
    }

    public function create()
    {
        $courses = Course::all();
        return view('backend.course_detail.create', compact('courses'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'course_id' => 'required|exists:courses,id',
            'duration' => 'required|string|max:255',
            'instructor_name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'overview' => 'nullable|string',
            'requirements' => 'nullable|string',
        ]);

        CourseDetail::create($request->all());
        return redirect()->route('course_detail.index')->with('success', 'Course detail added successfully!');
    }

    public function edit(CourseDetail $course_detail)
    {
        $courses = Course::all();
        return view('backend.course_detail.edit', compact('course_detail', 'courses'));
    }

    public function update(Request $request, CourseDetail $course_detail)
    {
        $request->validate([
            'course_id' => 'required|exists:courses,id',
            'duration' => 'required|string|max:255',
            'instructor_name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'overview' => 'nullable|string',
            'requirements' => 'nullable|string',
        ]);

        $course_detail->update($request->all());
        return redirect()->route('course_detail.index')->with('success', 'Course detail updated successfully!');
    }

    public function destroy(CourseDetail $course_detail)
    {
        $course_detail->delete();
        return redirect()->route('course_detail.index')->with('success', 'Course detail deleted successfully!');
    }
    public function course_details($id)
{
    $course = Course::with('detail')->findOrFail($id);
    return view('frontend.course_details', compact('course'));
}

}

