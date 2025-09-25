@extends('layouts.app')

@section('content')
<div class="container mt-4">

    {{-- Back to Books --}}
    <a href="{{ route('books.index') }}" class="btn btn-pink mb-3">← Back to Books</a>

    <h2 class="text-pink mb-4">📖 Book Details</h2>

    {{-- Success Message (if redirected here with message) --}}
    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="card shadow-sm rounded-4 border-0">
        <div class="card-body p-4 bg-light">
            <div class="row">
                <div class="col-md-8">
                    {{-- Main Book Info --}}
                    <h4 class="text-pink mb-3">{{ $book->title }}</h4>
                    
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item d-flex justify-content-between">
                            <span><strong>Book ID:</strong></span>
                            <span>{{ $book->book_id }}</span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between">
                            <span><strong>Internal ID:</strong></span>
                            <span>{{ $book->id }}</span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between">
                            <span><strong>Author:</strong></span>
                            <span>{{ $book->author->name ?? 'N/A' }}</span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between">
                            <span><strong>Publisher:</strong></span>
                            <span>{{ $book->publisher ?? 'N/A' }}</span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between">
                            <span><strong>Edition:</strong></span>
                            <span>{{ $book->edition ?? 'N/A' }}</span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between">
                            <span><strong>ISBN:</strong></span>
                            <span>{{ $book->isbn ?? 'N/A' }}</span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between">
                            <span><strong>Category:</strong></span>
                            <span>{{ $book->category->description ?? 'N/A' }}</span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between">
                            <span><strong>Created:</strong></span>
                            <span>{{ $book->created_at->format('M d, Y H:i') }}</span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between">
                            <span><strong>Last Updated:</strong></span>
                            <span>{{ $book->updated_at->format('M d, Y H:i') }}</span>
                        </li>
                    </ul>

                    {{-- Optional: Borrow Status (if you have borrow data) --}}
                    @if($book->borrowedBooks && $book->borrowedBooks->count() > 0)
                        <div class="mt-4">
                            <h5 class="text-pink">Borrow ⬤