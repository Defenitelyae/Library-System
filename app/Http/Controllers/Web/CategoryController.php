<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\BookCategory;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = BookCategory::paginate(15);
        return view('categories.index', compact('categories'));
    }

    public function show(BookCategory $category)
    {
        // Handles the "View" link
        return view('categories.show', compact('category'));
    }

    public function create()
    {
        return view('categories.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            // No 'category_id' – it doesn't exist; only validate what's in the form/migration
            'description' => 'required|string|max:255',
        ]);

        BookCategory::create($data);
        return redirect()->route('categories.index')->with('success', 'Category added!');
    }

    public function edit(BookCategory $category)
    {
        return view('categories.edit', compact('category'));
    }

    public function update(Request $request, BookCategory $category)
    {
        $data = $request->validate([
            'description' => 'required|string|max:255',
        ]);

        $category->update($data);
        return redirect()->route('categories.index')->with('success', 'Category updated!');
    }

    public function destroy(BookCategory $category)
    {
        $category->delete();
        return redirect()->route('categories.index')->with('success', 'Category deleted!');
    }
}