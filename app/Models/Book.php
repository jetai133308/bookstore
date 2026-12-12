<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    /** @use HasFactory<\Database\Factories\BookFactory> */
    use HasFactory;
    protected $fillable = ['title', 'author', 'description', 'price', 'image'];
    public function user()
    {
        return $this->belongsTo(\App\Models\User::class);
    }

}
