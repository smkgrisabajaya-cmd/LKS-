<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Loan extends Model
{

    protected $fillable = [
        'user_id',
        'book_id',
        'status',
        'borrow_date',
        'return_date',
    ];
    public function user()
    {
        return $this->belongsTo(AuthWeb::class, 'user_id');
    }
    public function Book()
    {
        return $this->belongsTo(Book::class, 'book_id');
    }
}
