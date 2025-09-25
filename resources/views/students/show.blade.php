@extends('layouts.app')
@section('content')
<h2>Student Details</h2>
<div class="card p-3">
<p><strong>Name:</strong> {{ $student->name }}</p>
<p><strong>Email:</strong> {{ $student->email }}</p>
<p><strong>Username:</strong> {{ $student->username }}</p>
</div>
@endsection
