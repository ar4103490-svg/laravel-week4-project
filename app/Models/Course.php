<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Course extends Model
{
    protected $fillable = [
        'student_id',
        'course_name',
        'teacher',
        'credit_hours',
    ];

    public function student()
    {
        return $this->belongsTo(Student::class);
    }
}