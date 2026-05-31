<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TeacherProfile extends Model
{
    protected $table = 'teacher_profile';
    protected $primaryKey = 'teacher_id';
    public $timestamps = false;
    protected $guarded = [];

    public function userAccount()
    {
        return $this->belongsTo(UserAccount::class, 'user_id', 'user_id');
    }

    public function person()
    {
        return $this->hasOneThrough(
            Person::class,
            UserAccount::class,
            'user_id',
            'person_id',
            'user_id',
            'person_id'
        );
    }

    public function groupAssignments()
    {
        return $this->hasMany(GroupTeacherAssignment::class, 'teacher_id', 'teacher_id');
    }
}