<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Course extends Model
{
    use HasFactory;
  protected $fillable = [
        'title',
        'description',
        'category_id',
        'duration_hours',
        'price',
        'level',
        'image',
        'status',
    ];

    /**
     * Relation: এক কোর্স একটি ক্যাটাগরির অন্তর্ভুক্ত
     */
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * Relation: এক কোর্সের অনেক Schedule থাকতে পারে
     */
    public function schedules()
    {
        return $this->hasMany(CourseSchedule::class);
    }

    /**
     * Relation: এক কোর্সে অনেক Review থাকতে পারে
     */
    public function reviews()
    {
        return $this->hasMany(Review::class);
    }
}

