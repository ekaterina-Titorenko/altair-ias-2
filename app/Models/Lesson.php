<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Lesson extends Model
{
    protected $table = 'lesson';
    protected $primaryKey = 'lesson_id';

    const CREATED_AT = 'created_at';
    const UPDATED_AT = 'updated_at';

    protected $guarded = [];

    public function group()
    {
        return $this->belongsTo(StudyGroup::class, 'group_id', 'group_id');
    }

    public function topic()
    {
        return $this->belongsTo(WorkingProgramTopic::class, 'topic_id', 'topic_id');
    }

    public function attendance()
    {
        return $this->hasMany(Attendance::class, 'lesson_id', 'lesson_id');
    }

    public function assignments()
    {
        return $this->hasMany(Assignment::class, 'lesson_id', 'lesson_id');
    }
}
