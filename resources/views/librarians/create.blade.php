@extends('layouts.app')

@section('content')
    <h1 class="mb-4">Add Librarian</h1>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('librarians.store') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label class="form-label">Lib ID</label>
            <input name="lib_id" value="{{ old('lib_id') }}" class="form-control @error('lib_id') is-invalid @enderror" required>
            @error('lib_id')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Name</label>
            <input name="name" value="{{ old('name') }}" class="form-control @error('name') is-invalid @enderror" required>
            @error('name')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="email" name="email" value="{{ old('email') }}" class="form-control @error('email') is-invalid @enderror" required>
            @error('email')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Type ID (Optional - e.g., 1 for Admin, 2 for Staff)</label>
            <input type="number" name="type_id" value="{{ old('type_id') }}" class="form-control @error('type_id') is-invalid @enderror" min="0">
            @error('type_id')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
            <small class="form-text text-muted">Leave blank if not applicable.</small>
        </div>

        <div class="text-center">
            <button class="btn btn-pink">Save</button>
        </div>
    </form>
@endsection