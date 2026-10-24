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
        'teacher_id',
        'student_count',
    ];
}
