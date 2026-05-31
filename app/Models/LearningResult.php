<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LearningResult extends Model
{
    protected $table = 'learning_result';
    protected $primaryKey = 'result_id';
    public $timestamps = false;
    protected $guarded = [];

    public function enrollment()
    {
        return $this->belongsTo(GroupStudentEnrollment::class, 'enrollment_id', 'enrollment_id');
    }

    public function certificate()
    {
        return $this->hasOne(Certificate::class, 'result_id', 'result_id');
    }
}