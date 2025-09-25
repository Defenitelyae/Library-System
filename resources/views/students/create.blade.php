@extends('layouts.app')
@section('content')
<h2>Add Student</h2>
<form action="{{ route('students.store') }}" method="POST" class="card p-3">
@csrf
<div class="mb-3">
  <label>Name</label>
  <input type="text" name="name" class="form-control" required>
</div>
<div class="mb-3">
  <label>Email</label>
  <input type="email" name="email" class="form-control" required>
</div>
<div class="mb-3">
  <label>Username</label>
  <input type="text" name="username" class="form-control" required>
</div>
<div class="mb-3">
  <label>Password</label>
  <input type="password" name="password" class="form-control" required>
</div>
<button class="btn btn-pink">Save</button>
</form>
@endsection
