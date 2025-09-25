@extends('layouts.app')
@section('content')
<h2>Edit Student</h2>
<form action="{{ route('students.update',$student) }}" method="POST" class="card p-3">
@csrf @method('PUT')
<div class="mb-3">
  <label>Name</label>
  <input type="text" name="name" value="{{ $student->name }}" class="form-control" required>
</div>
<div class="mb-3">
  <label>Email</label>
  <input type="email" name="email" value="{{ $student->email }}" class="form-control" required>
</div>
<div class="mb-3">
  <label>Username</label>
  <input type="text" name="username" value="{{ $student->username }}" class="form-control" required>
</div>
<button class="btn btn-pink">Update</button>
</form>
@endsection
