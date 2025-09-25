@extends('layouts.app')

@section('content')
<div class="container mt-4">

    {{-- Back to Books --}}
    <a href="{{ route('books.index') }}" class="btn btn-pink mb-3">← Back to Books</a>

    <h2 class="text-pink mb-4">✏️ Edit Book</h2>

    {{-- Error Display --}}
    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card shadow-sm rounded-4 border-0">
        <div class="card-body p-4 bg-light">
            <form action="{{ route('books.update', $book) }}" method="POST">  {{-- Use model binding --}}
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label">Book ID (Unique)</label>  {{-- Added this --}}
                    <input type="text" name="book_id" value="{{ old('book_id', $book->book_id) }}" class="form-control" required>
                    @error('book_id')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Title</label>
                    <input type="text" name="title" value="{{ old('title', $book->title) }}" class="form-control" required>
                    @error('title')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Author</label>
                    <select name="author_id" class="form-control" required>
                        @foreach($authors as $author)
                            <option value="{{ $author->id }}" {{ old('author_id', $book->author_id) == $author->id ? 'selected' : '' }}>
                                {{ $author->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('author_id')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Publisher</label>
                    <input type="text" name="publisher" value="{{ old('publisher', $book->publisher) }}" class="form-control">
                    @error('publisher')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Edition</label>
                    <input type="text" name="edition" value="{{ old('edition', $book->edition) }}" class="form-control">
                    @error('edition')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">ISBN</label>
                    <input type="text" name="isbn" value="{{ old('isbn', $book->isbn) }}" class="form-control">
                    @error('isbn')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Category</label>
                    <select name="category_id" class="form-control" required>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}" {{ old('category_id', $book->category_id) == $category->id ? 'selected' : '' }}>
                                {{ $category->description }}
                            </option>
                        @endforeach
                    </select>
                    @error('category_id')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>

                <button type="submit" class="btn btn-pink">💾 Update Book</button>
                <a href="{{ route('books.index') }}" class="btn btn-secondary">Cancel</a>
            </form>
        </div>
    </div>

</div>
@endsection