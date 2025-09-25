<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Librarian;
use Illuminate\Http\Request;

class LibrarianController extends Controller
{
    public function index()
    {
        $librarians = Librarian::paginate(15);
        return view('librarians.index', compact('librarians'));
    }

    public function create()
    {
        // No $types needed - just return the view
        return view('librarians.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'lib_id' => 'required|string|max:255|unique:librarians,lib_id',
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:librarians,email',
            'type_id' => 'nullable|integer', // Simple integer validation, no exists check
        ]);

        Librarian::create($data);

        return redirect()->route('librarians.index')->with('success', 'Librarian added!');
    }

    public function show(Librarian $librarian)
    {
        return view('librarians.show', compact('librarian'));
    }

    public function edit(Librarian $librarian)
    {
        // No $types needed
        return view('librarians.edit', compact('librarian'));
    }

    public function update(Request $request, Librarian $librarian)
    {
        $data = $request->validate([
            'lib_id' => 'required|string|max:255|unique:librarians,lib_id,' . $librarian->id,
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:librarians,email,' . $librarian->id,
            'type_id' => 'nullable|integer', // Simple integer validation
        ]);

        $librarian->update($data);

        return redirect()->route('librarians.index')->with('success', 'Librarian updated!');
    }

    public function destroy(Librarian $librarian)
    {
        $librarian->delete();
        return redirect()->route('librarians.index')->with('success', 'Librarian deleted!');
    }
}