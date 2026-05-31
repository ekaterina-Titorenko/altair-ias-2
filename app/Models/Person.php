<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Person extends Model
{
    protected $table = 'person';
    protected $primaryKey = 'person_id';
    public $timestamps = false;
    protected $guarded = [];

    public function userAccounts()
    {
        return $this->hasMany(UserAccount::class, 'person_id', 'person_id');
    }

    public function studentProfile()
    {
        return $this->hasOne(StudentProfile::class, 'person_id', 'person_id');
    }

    public function teacherProfile()
    {
        return $this->hasOne(TeacherProfile::class, 'person_id', 'person_id');
    }
}