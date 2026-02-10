<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;

// this verifies the if the role or the user is existing to the db
class User extends Authenticatable
{
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
    ];
}