<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Laravel\Sanctum\HasApiTokens;

class AuthWeb extends Authenticatable
{
    use HasApiTokens;
    protected $fillable=[
        'name',
        'email',
        'password',
        'role'
    ];

    public function loanUsers()
    {
        return $this->hasMany(Loan::class,'user_id');
    }
}
