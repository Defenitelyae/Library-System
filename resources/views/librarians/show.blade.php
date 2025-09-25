@extends('layouts.app')

@section('content')
    <h1>Librarian Details</h1>

    <ul class="list-group mb-3">
        <li class="list-group-item">ID: {{ $librarian->id }}</li>
        <li class="list-group-item">Lib ID: {{ $librarian->lib_id }}</li>
        <li class="list-group-item">Name: {{ $librarian->name }}</li>
        <li class="list-group-item">Email: {{ $librarian->email }}</li>
        <li class="list-group-item">Type ID: {{ $librarian->type_id ?? 'N/A' }}</li>
    </ul>

    <a href="{{ route('librarians.index') }}" class="btn btn-pink">Back</a>
@endsection