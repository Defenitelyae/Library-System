@extends('layouts.app')
@section('content')
<h1 class="mb-4">Edit Category</h1>

@if ($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form action="{{ route('categories.update', $category) }}" method="POST">
    @csrf @method('PUT')
    <div class="mb-3">
        <label class="form-label">Description</label>
        <input name="description" value="{{ old('description', $category->description) }}" class="form-control" required>
        @error('description')
            <div class="text-danger">{{ $message }}</div>
        @enderror
    </div>
    <button type="submit" class="btn btn-pink">Update</button>
    <a href="{{ route('categories.index') }}" class="btn btn-secondary">Cancel</a>
</form>
@endsection