<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;


class CourseController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $courses = Course::with('category')->get();
        return view('backend.course.index', compact('courses'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categories = Category::all(); 
        return view('backend.course.create', compact('categories'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Validation
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'category_id' => 'required|exists:categories,id',
            'duration_hours' => 'nullable|string|max:100',
            'price' => 'nullable|numeric',
            'level' => 'nullable|string|max:50',
            'status' => 'nullable|string|max:20',
            'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048', // file validation
        ]);

        $data = $request->all();

        // File Upload
        if ($request->hasFile('image')) {
            $imageName = time() . '.' . $request->image->extension();
            $request->image->storeAs('public/courses', $imageName); 
            $data['image'] = $imageName;
        }

        Course::create($data);

        return redirect()->route('course.index')
                         ->with('success', 'Course created successfully.');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Course $course)
    {
        $categories = Category::all(); 
        return view('backend.course.edit', compact('course', 'categories'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Course $course)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'category_id' => 'required|exists:categories,id',
            'duration_hours' => 'nullable|string|max:100',
            'price' => 'nullable|numeric',
            'level' => 'nullable|string|max:50',
            'status' => 'nullable|string|max:20',
            'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $data = $request->all();

        // File Upload (update)
        if ($request->hasFile('image')) {
            // পুরানো image delete করতে চাইলে এখানে unlink code add করা যাবে
            $imageName = time() . '.' . $request->image->extension();
            $request->image->storeAs('public/courses', $imageName); 
            $data['image'] = $imageName;
        }

        $course->update($data);

        return redirect()->route('course.index')
                         ->with('success', 'Course updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Course $course)
    {
        $course->delete();
        return redirect()->route('course.index')
                         ->with('success', 'Course deleted successfully.');
    }
}