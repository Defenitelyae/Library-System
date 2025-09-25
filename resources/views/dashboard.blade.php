@extends('layouts.app')
@section('content')
<h1 class="mb-4 text-center text-pink">Dashboard</h1>
<div class="row g-4">
  <div class="col-md-3">
    <div class="card p-3 text-center bg-light">
      <h5>Total Books</h5>
      <h2>{{ $totalBooks ?? 0 }}</h2>
    </div>
  </div>
  <div class="col-md-3">
    <div class="card p-3 text-center bg-light">
      <h5>Total Students</h5>
      <h2>{{ $totalStudents ?? 0 }}</h2>
    </div>
  </div>
  <div class="col-md-3">
    <div class="card p-3 text-center bg-light">
      <h5>Borrowed</h5>
      <h2>{{ $borrowed ?? 0 }}</h2>
    </div>
  </div>
  <div class="col-md-3">
    <div class="card p-3 text-center bg-light">
      <h5>Returned</h5>
      <h2>{{ $returned ?? 0 }}</h2>
    </div>
  </div>
</div>

<div class="card mt-5 p-3">
  <h5>Public API (Weather Example)</h5>
  <div id="weather">Loading weather...</div>
</div>

<script>
fetch('https://api.open-meteo.com/v1/forecast?latitude=14.6&longitude=121.0&current_weather=true')
  .then(res=>res.json())
  .then(data=>{
    document.getElementById('weather').innerHTML =
      `Current Temp: ${data.current_weather.temperature}°C`;
  });
</script>
@endsection
