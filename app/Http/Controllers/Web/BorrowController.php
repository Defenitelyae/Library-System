<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\BorrowedBook;
use App\Models\Book;
use App\Models\Student;
use App\Models\Librarian;
use Illuminate\Http\Request;

class BorrowController extends Controller
{
    public function index()
    {
        $borrowed = BorrowedBook::with(['book', 'student', 'librarian'])->paginate(15);
        $books = Book::all();
        $students = Student::all();
        $librarians = Librarian::all();  // For the inline form dropdown

        return view('borrows.index', compact('borrowed', 'books', 'students', 'librarians'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'book_id' => 'required|exists:books,id',
            'student_id' => 'required|exists:students,id',
            'lib_id' => 'required|exists:librarians,id',  // Librarian who handles borrow
        ]);

        // Auto-set dates
        $data['date_borrowed'] = now();
        $data['date_returned'] = null;

        BorrowedBook::create($data);

        return redirect()->route('borrows.index')->with('success', 'Book borrowed successfully!');
    }

   public function return(BorrowedBook $borrowedBook)
    {
        if ($borrowedBook->date_returned) {
            return redirect()->back()->with('error', 'Already returned!');
        }

        $borrowedBook->update(['date_returned' => now()]);

        return redirect()->back()->with('success', 'Book returned successfully!');
    }

    public function destroy(BorrowedBook $borrowedBook)
    {
        $borrowedBook->delete();
        return redirect()->back()->with('success', 'Borrow record deleted!');
    }
}
