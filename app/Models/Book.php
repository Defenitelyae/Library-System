<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;  
use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    use HasFactory;

    protected $fillable = ['book_id','title','author_id','publisher','edition','isbn','category_id'];

    public function author() { return $this->belongsTo(Author::class); }
    public function category() { return $this->belongsTo(BookCategory::class, 'category_id'); }
    public function borrowedBooks() { return $this->hasMany(BorrowedBook::class); }
}
