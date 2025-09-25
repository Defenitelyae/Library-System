@extends('layouts.app')

@section('content')
 {{-- Back to Dashboard --}}
    <a href="{{ route('dashboard') }}" class="btn btn-pink mb-3">
        ← Back to Dashboard
    </a>
    <div class="d-flex justify-content-between mb-3">
        <h2>Borrow / Return Books</h2>
    </div>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('borrows.store') }}" method="POST" class="card p-3 mb-4">
        @csrf
        <h4 class="mb-3">Borrow a New Book</h4>
        <div class="row">
            <div class="col-md-4 mb-3">
                <label class="form-label">Book</label>
                <select name="book_id" class="form-control @error('book_id') is-invalid @enderror" required>
                    <option value="">Select Book</option>
                    @foreach($books as $book)
                        <option value="{{ $book->id }}" {{ old('book_id') == $book->id ? 'selected' : '' }}>
                            {{ $book->title }}
                        </option>
                    @endforeach
                </select>
                @error('book_id')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <div class="col-md-4 mb-3">
                <label class="form-label">Student</label>
                <select name="student_id" class="form-control @error('student_id') is-invalid @enderror" required>
                    <option value="">Select Student</option>
                    @foreach($students as $student)
                        <option value="{{ $student->id }}" {{ old('student_id') == $student->id ? 'selected' : '' }}>
                            {{ $student->name }}
                        </option>
                    @endforeach
                </select>
                @error('student_id')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <div class="col-md-4 mb-3">
                <label class="form-label">Librarian (Handler)</label>
                <select name="lib_id" class="form-control @error('lib_id') is-invalid @enderror" required>
                    <option value="">Select Librarian</option>
                    @foreach($librarians as $librarian)
                        <option value="{{ $librarian->id }}" {{ old('lib_id') == $librarian->id ? 'selected' : '' }}>
                            {{ $librarian->name }} ({{ $librarian->lib_id }})
                        </option>
                    @endforeach
                </select>
                @error('lib_id')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
        </div>
        <div class="text-center">
            <button type="submit" class="btn btn-pink">Borrow Book</button>
        </div>
    </form>

    <h4>Borrowed Books</h4>
    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>Book</th>
                <th>Student</th>
                <th>Librarian</th>
                <th>Borrowed Date</th>
                <th>Return Date</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            @forelse($borrowed as $br)
                <tr>
                    <td>{{ $br->book->title ?? 'Unknown Book' }}</td>
                    <td>{{ $br->student->name ?? 'Unknown Student' }}</td>
                    <td>{{ $br->librarian->name ?? 'Unknown Librarian' }}</td>
                    <td>{{ $br->date_borrowed->format('Y-m-d') }}</td>
                    <td>
                        @if(!$br->date_returned)
                            <form action="{{ route('borrows.return', $br->id) }}" method="POST" class="d-inline">
                                @csrf
                                <button type="submit" class="btn btn-sm btn-pink" onclick="return confirm('Mark as returned?')">Return</button>
                            </form>
                        @else
                            {{ $br->date_returned->format('Y-m-d') }}
                        @endif
                    </td>
                    <td>
                        <form action="{{ route('borrows.destroy', $br->id) }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Delete this record?')">Delete</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="text-center">No borrows yet.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    {{ $borrowed->links() }}
@endsection