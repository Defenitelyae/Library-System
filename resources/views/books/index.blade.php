@extends('layouts.app')

@section('content')
<div class="container mt-4">

    {{-- Back to Dashboard --}}
    <a href="{{ route('dashboard') }}" class="btn btn-pink mb-3">
        ← Back to Dashboard
    </a>

    {{-- Header --}}
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="text-pink">📚 Books</h2>
        <a href="{{ route('books.create') }}" class="btn btn-pink">➕ Add New Book</a>
    </div>

    {{-- Success Message --}}
    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    {{-- Books Table --}}
    <div class="card shadow-sm rounded-4 border-0">
        <div class="card-body p-4 bg-light">
            <table class="table table-hover align-middle">
                <thead class="table-pink text-white">
                    <tr>
                        <th>ID</th>
                        <th>Book ID</th>  {{-- Added this column --}}
                        <th>Title</th>
                        <th>Author</th>
                        <th>Publisher</th>
                        <th>Edition</th>
                        <th>ISBN</th>
                        <th>Category</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($books as $book)
                        <tr>
                            <td>{{ $book->id }}</td>
                            <td>{{ $book->book_id }}</td>  {{-- Added display --}}
                            <td>{{ $book->title }}</td>
                            <td>{{ $book->author->name ?? 'N/A' }}</td>
                            <td>{{ $book->publisher ?? 'N/A' }}</td>
                            <td>{{ $book->edition ?? 'N/A' }}</td>
                            <td>{{ $book->isbn ?? 'N/A' }}</td>
                            <td>{{ $book->category->description ?? 'N/A' }}</td>
                            <td>
                                <a href="{{ route('books.show', $book) }}" class="btn btn-sm btn-outline-secondary">👁️ View</a>  {{-- Added View link --}}
                                <a href="{{ route('books.edit', $book) }}" class="btn btn-sm btn-outline-pink">
                                    ✏️ Edit
                                </a>

                                <form action="{{ route('books.destroy', $book) }}" 
                                      method="POST" class="d-inline"
                                      onsubmit="return confirm('Are you sure you want to delete this book?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger">
                                        🗑️ Delete
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="text-center text-muted">  {{-- Updated colspan --}}
                                No books found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Added Pagination --}}
    <div class="d-flex justify-content-center mt-3">
        {{ $books->links() }}
    </div>

</div>
@endsection