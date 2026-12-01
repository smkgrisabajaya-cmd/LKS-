<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Loan extends Model
{
    public function loan()
    {
        $this->belongsTo(Loan::class);
    }
}
