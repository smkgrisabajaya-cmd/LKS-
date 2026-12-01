<?php

namespace App\Models;

use Laravel\Sanctum\HasApiTokens;
use Illuminate\Foundation\Auth\User as Authenticatable;

class AuthApiModel extends Authenticatable
{
    use HasApiTokens;

    protected $table='AuthApi';

    protected $fillable=[
        'name',
        'email',
        'password'
    ];
}
