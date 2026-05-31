<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Assignment extends Model
{
    protected $table = 'assignment';
    protected $primaryKey = 'assignment_id';

    const CREATED_AT = 'created_at';
    const UPDATED_AT = null;

    protected $guarded = [];

    public function group()
    {
        return $this->belongsTo(StudyGroup::class, 'group_id', 'group_id');
    }

    public function topic()
    {
        return $this->belongsTo(WorkingProgramTopic::class, 'topic_id', 'topic_id');
    }
    public function lesson()
    {
        return $this->belongsTo(Lesson::class, 'lesson_id', 'lesson_id');
    }

    public function submissions()
    {
        return $this->hasMany(AssignmentSubmission::class, 'assignment_id', 'assignment_id');
    }
}
