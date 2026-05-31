<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RegistrationApplication extends Model
{
    protected $table = 'registration_application';
    protected $primaryKey = 'application_id';
    public $timestamps = false;
    protected $guarded = [];

    public function student()
    {
        return $this->belongsTo(StudentProfile::class, 'student_id', 'student_id');
    }

    public function course()
    {
        return $this->belongsTo(ProgramCourse::class, 'course_id', 'course_id');
    }

    public function enrollment()
    {
        return $this->hasOne(GroupStudentEnrollment::class, 'application_id', 'application_id');
    }
}
