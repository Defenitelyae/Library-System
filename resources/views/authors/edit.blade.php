@extends('layouts.app')
@section('content')
<h1>Edit Author</h1>
<form action="{{ route('authors.update',$author->id) }}" method="POST">
  @csrf @method('PUT')
  <div class="mb-3"><label class="form-label">Name</label><input name="name" value="{{ $author->name }}" class="form-control"></div>
  <div class="mb-3"><label class="form-label">Email</label><input name="email" value="{{ $author->email }}" class="form-control"></div>
  <button class="btn btn-pink">Update</button>
</form>
@endsection
