<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EnrollmentRequst extends Model
{
    use HasFactory;
    protected $fillable = [
        'course_id',
        'name',
        'email',
        'phone',
        'address',
        'status',
    ];

    public function course()
    {
        return $this->belongsTo(Course::class, 'course_id');
    }
}
