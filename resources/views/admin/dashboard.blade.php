@extends('layouts.admin')

@section('content')

<h1 class="title">Admin Dashboard</h1>

<div class="stats">

<div class="card">
<h3>Total Bookings</h3>
<p>{{ $totalBookings }}</p>
</div>

<div class="card">
<h3>Today's Bookings</h3>
<p>{{ $todayBookings }}</p>
</div>

<div class="card">
<h3>Total Users</h3>
<p>{{ $totalUsers }}</p>
</div>

<div class="card">
<h3>Total Services</h3>
<p>{{ $totalServices }}</p>
</div>

<div class="card">
<h3>Total Staff</h3>
<p>{{ $totalStaff }}</p>
</div>

</div>

<style>

.title{
margin-bottom:30px;
}

.stats{
display:grid;
grid-template-columns:repeat(auto-fit,minmax(200px,1fr));
gap:20px;
}

.card{
background:#111;
border:1px solid #333;
padding:25px;
border-radius:10px;
text-align:center;
}

.card h3{
color:#aaa;
font-size:14px;
margin-bottom:10px;
}

.card p{
font-size:28px;
font-weight:bold;
}

</style>

@endsection