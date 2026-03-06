@extends('layouts.app')

@section('content')

<style>
body {
    background:#0f0f0f;
    color:#fff;
}

.staff-wrapper {
    max-width:1100px;
    margin:auto;
    padding:60px 20px;
}

.staff-grid {
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(220px,1fr));
    gap:40px;
    margin-top:40px;
}

.staff-card {
    text-align:center;
}

.staff-img {
    width:180px;
    height:180px;
    border-radius:50%;
    object-fit:cover;
    border:4px solid #2a2a2a;
}

.rating {
    margin-top:-25px;
    background:#fff;
    color:#000;
    display:inline-block;
    padding:6px 12px;
    border-radius:20px;
    font-weight:600;
}

.staff-name {
    margin-top:15px;
    font-size:20px;
    font-weight:600;
}

.select-btn {
    margin-top:15px;
    display:inline-block;
    padding:8px 22px;
    border:2px solid #AF6D1D;
    border-radius:25px;
    color:#fff;
    text-decoration:none;
}

.select-btn:hover {
    background:#AF6D1D;
}
</style>

<div class="staff-wrapper">

<a href="{{ url()->previous() }}" style="color:#aaa;">← Back</a>

<h1 style="color:#AF6D1D; margin-top:20px;">Select Staff</h1>

<div class="staff-grid">

@foreach($staff as $s)

    <div class="staff-card">

        <img src="{{ asset($s->image) }}" class="staff-img">

        <div class="rating">
            {{ $s->rating }} ⭐
        </div>

        <div class="staff-name">
            {{ $s->name }}
        </div>

        <a href="{{ route('booking.time', [$service->id, $s->id]) }}" class="select-btn">
            Select
        </a>

    </div>

@endforeach

</div>
</div>

@endsection