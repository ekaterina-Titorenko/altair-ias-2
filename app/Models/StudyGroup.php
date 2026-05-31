<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StudyGroup extends Model
{
    protected $table = 'study_group';
    protected $primaryKey = 'group_id';
    public $timestamps = false;
    protected $guarded = [];

    public function course()
    {
        return $this->belongsTo(ProgramCourse::class, 'course_id', 'course_id');
    }

    public function enrollments()
    {
        return $this->hasMany(GroupStudentEnrollment::class, 'group_id', 'group_id');
    }

    public function lessons()
    {
        return $this->hasMany(Lesson::class, 'group_id', 'group_id');
    }

    public function assignments()
    {
        return $this->hasMany(Assignment::class, 'group_id', 'group_id');
    }
}
