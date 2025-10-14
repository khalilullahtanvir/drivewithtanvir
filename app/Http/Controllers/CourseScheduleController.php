<?php

namespace App\Http\Controllers;

use App\Models\CourseSchedule;
use App\Models\Course;
use Illuminate\Http\Request;


class CourseScheduleController extends Controller
{
    /**
     * Display a listing of the resource.
     */
  public function index()
{
    $schedules = CourseSchedule::with('course')->get();
    return view('backend.course_schedules.index', compact('schedules'));
}


    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $courses = Course::all();
        return view('backend.course_schedules.create', compact('courses'));
    }

    /**
     * Store a newly created resource in storage.
     */
  public function store(Request $request)
{
    // $request->validate([
    //     'course_id' => 'required|exists:courses,id',
    //     'days' => 'required|string|max:255', // এখানে 'days' ব্যবহার করুন
    //     'start_time' => 'required|date_format:H:i',
    //     'end_time' => 'nullable|date_format:H:i|after:start_time',
    //     'location' => 'nullable|string|max:255',
    //     'capacity' => 'nullable|integer'
    // ]);

    try {
        CourseSchedule::create($request->only([
            'course_id',
            'days', // এখানে 'days' ব্যবহার করুন
            'start_time',
            'end_time',
            'location',
            'capacity'
        ]));

        return redirect()->route('course_schedules.index')
                         ->with('success', 'Schedule created successfully.');
    } catch (\Exception $e) {
        dd($e->getMessage());
        return redirect()->back()
            ->withInput()
            ->with('error', 'Error creating schedule: ' . $e->getMessage());
    }
}
    /**
     * Show the form for editing the specified resource.
     */
    public function edit(CourseSchedule $courseSchedule)
    {
        $courses = Course::all();
        return view('backend.course_schedules.edit', compact('courseSchedule', 'courses'));
    }

  public function update(Request $request, CourseSchedule $courseSchedule)
{
    $request->validate([
        'course_id' => 'required|exists:courses,id',
        'days' => 'required|string|max:255', // এখানে 'days' ব্যবহার করুন
        'start_time' => 'required|date_format:H:i',
        'end_time' => 'nullable|date_format:H:i|after:start_time',
        'location' => 'nullable|string|max:255',
        'capacity' => 'nullable|integer',
        'status' => 'required|in:active,inactive',
    ]);

    try {
        $courseSchedule->update($request->only([
            'course_id',
            'days', // এখানে 'days' ব্যবহার করুন
            'start_time',
            'end_time',
            'location',
            'capacity',
            'status'
        ]));

        return redirect()->route('course_schedules.index')
                         ->with('success', 'Schedule updated successfully.');
    } catch (\Exception $e) {
        return redirect()->back()
            ->withInput()
            ->with('error', 'Error updating schedule: ' . $e->getMessage());
    }
}
    /**
     * Remove the specified resource from storage.
     */
    public function destroy(CourseSchedule $courseSchedule)
    {
        try {
            $courseSchedule->delete();

            return redirect()->route('course_schedules.index')
                             ->with('success', 'Schedule deleted successfully.');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Error deleting schedule: ' . $e->getMessage());
        }
    }
}
