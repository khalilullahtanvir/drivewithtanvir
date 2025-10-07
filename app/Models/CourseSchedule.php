<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CourseSchedule extends Model
{
    use HasFactory;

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