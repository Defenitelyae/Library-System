@extends('layouts.app')

@section('content')
 {{-- Back to Dashboard --}}
    <a href="{{ route('dashboard') }}" class="btn btn-pink mb-3">
        ← Back to Dashboard
    </a>
    <div class="d-flex justify-content-between mb-3">
        <h1>Librarians</h1>
        <a href="{{ route('librarians.create') }}" class="btn btn-pink">Add Librarian</a>
    </div>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-striped">
        <thead>
            <tr>
                <th>ID</th>
                <th>Lib ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Type ID</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            @foreach($librarians as $librarian)
                <tr>
                    <td>{{ $librarian->id }}</td>
                    <td>{{ $librarian->lib_id }}</td>
                    <td>{{ $librarian->name }}</td>
                    <td>{{ $librarian->email }}</td>
                    <td>{{ $librarian->type_id ?? 'N/A' }}</td>
                    <td>
                        <a href="{{ route('librarians.show', $librarian->id) }}" class="btn btn-sm btn-secondary">View</a>
                        <a href="{{ route('librarians.edit', $librarian->id) }}" class="btn btn-sm btn-primary">Edit</a>
                        <form action="{{ route('librarians.destroy', $librarian->id) }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">Delete</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    {{ $librarians->links() }}
@endsection