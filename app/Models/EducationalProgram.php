<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EducationalProgram extends Model
{
    protected $table = 'educational_program';
    protected $primaryKey = 'program_id';
    public $timestamps = false;
    protected $guarded = [];

    public function courses()
    {
        return $this->hasMany(ProgramCourse::class, 'program_id', 'program_id');
    }
}