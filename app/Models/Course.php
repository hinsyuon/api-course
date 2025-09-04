<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Course extends Model
{
    protected $fillable = [
        'course_name',
        'schedule_day_id',
        'start_time',
        'end_time',
        'start_date',
        'end_date',
        'description',
    ];

    // set up relationships
    public function schedule_day()
    {
        return $this->belongsTo(ScheduleDay::class, 'schedule_day_id', 'id');
    }   
}
