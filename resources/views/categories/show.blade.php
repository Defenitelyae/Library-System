@extends('layouts.app')
@section('content')
<h1>Category Details</h1>
<ul class="list-group mb-3">
    <li class="list-group-item"><strong>ID:</strong> {{ $category->id }}</li>
    <li class="list-group-item"><strong>Description:</strong> {{ $category->description }}</li>
    @if($category->books->count() > 0)
        <li class="list-group-item">
            <strong>Books:</strong> {{ $category->books->count() }} books in this category.
        </li>
    @endif
</ul>
<a href="{{ route('categories.index') }}" class="btn btn-pink">Back to Categories</a>
@endsection