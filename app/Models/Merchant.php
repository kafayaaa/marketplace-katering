<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;

class Merchant extends Authenticatable
{

    protected $fillable = [
        'name',
        'email',
        'password',
        'address',
        'phone',
        'bio',
        'image'
    ];

}
