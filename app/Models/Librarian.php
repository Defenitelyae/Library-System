<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Librarian extends Model
{
    use HasFactory;

    protected $fillable = ['lib_id', 'name', 'email', 'type_id'];

    public function borrowedBooks()
    {
        return $this->hasMany(BorrowedBook::class, 'lib_id');
    }

    
}