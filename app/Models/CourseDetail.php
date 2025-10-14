<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CourseDetail extends Model
{
    use HasFactory;

    protected $fillable = [
        'course_id','duration', 'instructor_name', 'price', 'overview', 'requirements'
    ];

    public function course()
    {
        return $this->belongsTo(Course::class);
    }
}
