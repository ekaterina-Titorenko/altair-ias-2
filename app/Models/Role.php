<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Role extends Model
{
    protected $table = 'role';
    protected $primaryKey = 'role_id';
    public $timestamps = false;
    protected $guarded = [];

    public function users()
    {
        return $this->belongsToMany(
            UserAccount::class,
            'technopark_user_role',
            'role_id',
            'user_id'
        );
    }
}