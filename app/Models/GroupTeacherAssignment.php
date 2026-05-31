<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GroupTeacherAssignment extends Model
{
    protected $table = 'group_teacher_assignment';
    protected $primaryKey = 'assignment_id';
    public $timestamps = false;
    protected $guarded = [];

    public function teacher()
    {
        return $this->belongsTo(TeacherProfile::class, 'teacher_id', 'teacher_id');
    }

    public function group()
    {
        return $this->belongsTo(StudyGroup::class, 'group_id', 'group_id');
    }
}