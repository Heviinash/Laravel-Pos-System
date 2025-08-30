<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;

class Merchant extends Authenticatable
{
    protected $fillable = [
        'name', 'email', 'password', 'phone_number', 'address', 'is_active','merchant_logo',
    ];

    protected $hidden = [
        'password', 'remember_token',
    ];
}


