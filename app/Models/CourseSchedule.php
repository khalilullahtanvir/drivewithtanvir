<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CourseSchedule extends Model
{
    use HasFactory;

    protected $fillable = [
        'course_id',
        'start_time',
        'end_time',
        'days',
        'location',
        'capacity'
    ];

  public function course()
{
    return $this->belongsTo(\App\Models\Course::class);
}
};
