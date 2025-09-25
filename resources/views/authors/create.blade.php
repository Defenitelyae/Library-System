@extends('layouts.app')
@section('content')
<h1>Add Author</h1>
<form action="{{ route('authors.store') }}" method="POST">
  @csrf
  <div class="mb-3"><label class="form-label">Name</label><input name="name" class="form-control"></div>
  <div class="mb-3"><label class="form-label">Email</label><input name="email" class="form-control"></div>
  <button class="btn btn-pink">Save</button>
</form>
@endsection
