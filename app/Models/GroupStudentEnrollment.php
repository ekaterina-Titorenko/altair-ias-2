<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GroupStudentEnrollment extends Model
{
    protected $table = 'group_student_enrollment';
    protected $primaryKey = 'enrollment_id';
    public $timestamps = false;
    protected $guarded = [];

    public function student()
    {
        return $this->belongsTo(StudentProfile::class, 'student_id', 'student_id');
    }

    public function group()
    {
        return $this->belongsTo(StudyGroup::class, 'group_id', 'group_id');
    }

    public function attendance()
    {
        return $this->hasMany(Attendance::class, 'enrollment_id', 'enrollment_id');
    }

    public function learningResult()
    {
        return $this->hasOne(LearningResult::class, 'enrollment_id', 'enrollment_id');
    }

    public function assignmentSubmissions()
    {
        return $this->hasMany(AssignmentSubmission::class, 'enrollment_id', 'enrollment_id');
    }
}
