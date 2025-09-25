<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Book;
use App\Models\Student;
use App\Models\BorrowedBook;

class DashboardController extends Controller
{
    public function index()
    {
        $totalBooks = Book::count();
        $totalStudents = Student::count();
        $borrowed = BorrowedBook::whereNull('date_returned')->count();
        $returned = BorrowedBook::whereNotNull('date_returned')->count();

        return view('dashboard', compact('totalBooks','totalStudents','borrowed','returned'));
    }
}
