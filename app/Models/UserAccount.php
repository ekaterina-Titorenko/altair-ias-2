<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserAccount extends Model
{
    protected $table = 'user_account';
    protected $primaryKey = 'user_id';
    public $timestamps = false;
    protected $guarded = [];

    public function person()
    {
        return $this->belongsTo(Person::class, 'person_id', 'person_id');
    }

    public function roles()
    {
        return $this->belongsToMany(
            Role::class,
            'technopark_user_role',
            'user_id',
            'role_id'
        );
    }
}