@extends('layouts.app')
@section('content')
 {{-- Back to Dashboard --}}
    <a href="{{ route('dashboard') }}" class="btn btn-pink mb-3">
        ← Back to Dashboard
    </a>
<div class="d-flex justify-content-between mb-3">
  <h1>Authors</h1>
  <a href="{{ route('authors.create') }}" class="btn btn-pink">Add Author</a>
</div>
<table class="table table-striped">
  <thead><tr><th>ID</th><th>Name</th><th>Email</th><th>Action</th></tr></thead>
  <tbody>
  @foreach($authors as $author)
    <tr>
      <td>{{ $author->id }}</td>
      <td>{{ $author->name }}</td>
      <td>{{ $author->email }}</td>
      <td>
        <a href="{{ route('authors.show',$author->id) }}" class="btn btn-sm btn-secondary">View</a>
        <a href="{{ route('authors.edit',$author->id) }}" class="btn btn-sm btn-primary">Edit</a>
        <form action="{{ route('authors.destroy',$author->id) }}" method="POST" class="d-inline">
          @csrf @method('DELETE')
          <button class="btn btn-sm btn-danger">Delete</button>
        </form>
      </td>
    </tr>
  @endforeach
  </tbody>
</table>
@endsection
