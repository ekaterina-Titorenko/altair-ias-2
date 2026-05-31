<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WorkingProgramTopic extends Model
{
    protected $table = 'working_program_topic';
    protected $primaryKey = 'topic_id';

    public $timestamps = false;

    protected $guarded = [];

    public function workingProgram()
    {
        return $this->belongsTo(WorkingProgram::class, 'working_program_id', 'working_program_id');
    }
}