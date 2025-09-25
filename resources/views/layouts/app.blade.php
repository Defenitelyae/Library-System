<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lab Exam Library System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #ffeef6; }
        .navbar, .footer { background-color: #f8a1c4; }
        .card { border: none; border-radius: 15px; }
        .btn-pink { background-color: #f06292; color:white; }
        .btn-pink:hover { background-color: #ec407a; color:white; }
        a { color: #d81b60; }
    </style>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-light px-4">
  <a class="navbar-brand fw-bold text-white" href="{{ route('dashboard') }}">Library System</a>
  <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
    <span class="navbar-toggler-icon"></span>
  </button>
<div class="collapse navbar-collapse" id="navbarNav">
    <ul class="navbar-nav ms-auto">
      <li class="nav-item nav-underline">
        <a class="nav-link text-white {{ request()->routeIs('students.*') ? 'active fw-bold text-pink' : '' }}" href="{{ route('students.index') }}">Students</a>
      </li>
      <li class="nav-item nav-underline">
        <a class="nav-link text-white {{ request()->routeIs('books.*') ? 'active fw-bold text-pink' : '' }}" href="{{ route('books.index') }}">Books</a>
      </li>
      <li class="nav-item nav-underline">
        <a class="nav-link text-white {{ request()->routeIs('authors.*') ? 'active fw-bold text-pink' : '' }}" href="{{ route('authors.index') }}">Authors</a>
      </li>
      <li class="nav-item nav-underline">
        <a class="nav-link text-white {{ request()->routeIs('categories.*') ? 'active fw-bold text-pink' : '' }}" href="{{ route('categories.index') }}">Categories</a>
      </li>
      <li class="nav-item nav-underline">
        <a class="nav-link text-white {{ request()->routeIs('librarians.*') ? 'active fw-bold text-pink' : '' }}" href="{{ route('librarians.index') }}">Librarians</a>
      </li>
      <li class="nav-item nav-underline">
        <a class="nav-link text-white {{ request()->routeIs('borrows.*') ? 'active fw-bold text-pink' : '' }}" href="{{ route('borrows.index') }}">Borrow</a>
      </li>
    </ul>
</div>
</nav>

<div class="container py-4">
    @yield('content')
</div>

<footer class="footer text-center py-3 text-white">
    &copy; {{ date('Y') }} Lab Exam Library System
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
