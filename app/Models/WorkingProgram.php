<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WorkingProgram extends Model
{
    protected $table = 'working_program';
    protected $primaryKey = 'working_program_id';

    const CREATED_AT = 'created_at';
    const UPDATED_AT = 'updated_at';

    protected $guarded = [];

    public function course()
    {
        return $this->belongsTo(ProgramCourse::class, 'course_id', 'course_id');
    }

    public function topics()
    {
        return $this->hasMany(WorkingProgramTopic::class, 'working_program_id', 'working_program_id')
            ->orderBy('topic_order');
    }

    public function getTopicsHoursSumAttribute()
    {
        return $this->topics->sum('planned_hours');
    }

    public function getHoursDifferenceAttribute()
    {
        return (int) $this->total_hours - (int) $this->topics_hours_sum;
    }
}