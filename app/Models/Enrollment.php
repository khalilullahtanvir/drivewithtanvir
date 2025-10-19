<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Student;
use App\Models\Course;
use App\Models\Payment;
use App\Models\EnrollmentRequst;

class Enrollment extends Model
{
    use HasFactory;

    protected $fillable = [
        'student_id', 'course_id', 'enroll_date', 'amount_paid'
    ];

    public function student()
    {
        return $this->belongsTo(Student::class, 'student_id');
    }

    public function course()
    {
        return $this->belongsTo(Course::class, 'course_id');
    }
    public function eneollmendate()
    {
        return $this->hasMany(Enrollment::class);
    }
    public function payment()
    {
        return $this->hasOne(Payment::class);
    }
    public function enrollmentRequest()
    {
        return $this->hasOne(EnrollmentRequst::class, 'student_id', 'student_id')
                    ->where('course_id', $this->course_id);
    }
    

}
