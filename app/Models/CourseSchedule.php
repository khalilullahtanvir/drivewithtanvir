<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class CourseSchedule extends Model
{
    use HasFactory;
 protected $table = 'course_schedules'; // table name নিশ্চিত করার জন্য
 protected $fillable = [
    'course_id',
    'days', // নিশ্চিত করুন এখান 'days' আছে
    'start_time',
    'end_time',
    'location',
    'capacity'
];
    

    public function course()
    {
        return $this->belongsTo(\App\Models\Course::class);
    }
};