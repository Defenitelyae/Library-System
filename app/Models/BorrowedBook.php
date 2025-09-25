<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BorrowedBook extends Model
{
    use HasFactory;

    protected $fillable = [
        'book_id',
        'student_id',
        'date_borrowed',
        'date_returned',
        'lib_id'  // Added this - was missing
    ];

    protected $casts = [
        'date_borrowed' => 'datetime',
        'date_returned' => 'datetime',
    ];

    public function book()
    {
        return $this->belongsTo(Book::class);
    }

    public function student()
    {
        return $this->belongsTo(Student::class);
    }

    public function librarian()  // Added for displaying who handled the borrow
    {
        return $this->belongsTo(Librarian::class, 'lib_id');
    }
}