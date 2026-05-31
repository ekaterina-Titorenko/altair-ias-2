<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StudentProfile extends Model
{
    protected $table = 'student_profile';
    protected $primaryKey = 'student_id';
    public $timestamps = false;
    protected $guarded = [];

    public function person()
    {
        return $this->belongsTo(Person::class, 'person_id', 'person_id');
    }

    public function applications()
    {
        return $this->hasMany(RegistrationApplication::class, 'student_id', 'student_id');
    }

    public function enrollments()
    {
        return $this->hasMany(GroupStudentEnrollment::class, 'student_id', 'student_id');
    }
}