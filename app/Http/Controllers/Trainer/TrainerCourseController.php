<?php

namespace App\Http\Controllers\Trainer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Course;
use Illuminate\Support\Facades\Auth;
use App\Models\Trainer;

class TrainerCourseController extends Controller
{
    public function index(){
        $trainer_id = Auth::guard('trainer')->id();
        $courses = Course::where('trainer_id', $trainer_id)->get();
        return view('trainer_panel.courses.index', compact('courses'));
    }
}
