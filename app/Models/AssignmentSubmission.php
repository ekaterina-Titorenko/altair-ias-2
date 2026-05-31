<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AssignmentSubmission extends Model
{
    protected $table = 'assignment_submission';
    protected $primaryKey = 'submission_id';

    public $timestamps = false;

    protected $guarded = [];

    public function assignment()
    {
        return $this->belongsTo(Assignment::class, 'assignment_id', 'assignment_id');
    }

    public function enrollment()
    {
        return $this->belongsTo(GroupStudentEnrollment::class, 'enrollment_id', 'enrollment_id');
    }
}