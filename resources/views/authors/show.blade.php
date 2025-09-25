@extends('layouts.app')
@section('content')
<h1>{{ $author->name }}</h1>
<ul class="list-group mb-3">
  <li class="list-group-item">Email: {{ $author->email }}</li>
</ul>
<a href="{{ route('authors.index') }}" class="btn btn-pink">Back</a>
@endsection
