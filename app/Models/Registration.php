<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Registration extends Model
{
    protected $fillable = ['student_name', 'student_email', 'course_id'];

    public function course()
    {
        return $this->belongsTo(Course::class);
    }
}