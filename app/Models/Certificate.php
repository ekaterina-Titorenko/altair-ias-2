<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Certificate extends Model
{
    protected $table = 'certificate';
    protected $primaryKey = 'certificate_id';
    public $timestamps = false;
    protected $guarded = [];

    public function learningResult()
    {
        return $this->belongsTo(LearningResult::class, 'result_id', 'result_id');
    }
}