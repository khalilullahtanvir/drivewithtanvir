<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
  
    use HasFactory;

    protected $fillable = [
        'name',
        'type',
        'description',
        'parent_id',
        'image',
        'status',
    ];

    /**
     * এক ক্যাটাগরির অনেক কোর্স থাকতে পারে
     */
    public function courses()
    {
        return $this->hasMany(Course::class);
    }
}
