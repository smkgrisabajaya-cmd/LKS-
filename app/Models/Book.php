<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    protected $fillable=[
        'title',
        'stock',
        'author'
    ];

    public function book()
    {
        $this->hasMany(Book::class);
    }
}
