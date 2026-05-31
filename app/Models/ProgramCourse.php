<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProgramCourse extends Model
{
    protected $table = 'program_course';
    protected $primaryKey = 'course_id';
    public $timestamps = false;
    protected $guarded = [];

    public function educationalProgram()
    {
        return $this->belongsTo(EducationalProgram::class, 'program_id', 'program_id');
    }

    public function groups()
    {
        return $this->hasMany(StudyGroup::class, 'course_id', 'course_id');
    }

    public function applications()
    {
        return $this->hasMany(RegistrationApplication::class, 'course_id', 'course_id');
    }

    public function workingProgram()
    {
        return $this->hasOne(WorkingProgram::class, 'course_id', 'course_id');
    }
}
