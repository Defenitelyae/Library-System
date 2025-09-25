@extends('layouts.app')
@section('content')
 {{-- Back to Dashboard --}}
    <a href="{{ route('dashboard') }}" class="btn btn-pink mb-3">
        ← Back to Dashboard
    </a>
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2>Students</h2>
    <a href="{{ route('students.create') }}" class="btn btn-pink">Add Student</a>
</div>
<table class="table table-bordered table-striped">
  <thead class="table-pink">
    <tr>
      <th>ID</th><th>Name</th><th>Email</th><th>Username</th><th>Actions</th>
    </tr>
  </thead>
  <tbody>
    @foreach($students as $student)
    <tr>
      <td>{{ $student->id }}</td>
      <td>{{ $student->name }}</td>
      <td>{{ $student->email }}</td>
      <td>{{ $student->username }}</td>
      <td>
        <a href="{{ route('students.edit',$student) }}" class="btn btn-sm btn-pink">Edit</a>
        <form action="{{ route('students.destroy',$student) }}" method="POST" class="d-inline">
          @csrf @method('DELETE')
          <button class="btn btn-sm btn-danger">Delete</button>
        </form>
      </td>
    </tr>
    @endforeach
  </tbody>
</table>
@endsection
