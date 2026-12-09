<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Schedule extends Model
{
    //
    protected $fillable = [
        'subject_name',
        'section',
        'day',
        'start_time',
        'end_time',
        'room',
        'year_level',
        'course',
        'teacher_id',
        'student_count',
    ];

    public function teacher()
    {
        return $this->belongsTo(User::class, 'teacher_id');
    }
}
