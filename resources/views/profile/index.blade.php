@extends('layouts.app')

@section('content')

<h1>My Profile</h1>

@if(session('success'))
<div style="background:#1DB954;padding:10px;margin-bottom:20px;">
{{ session('success') }}
</div>
@endif

<form method="POST" action="{{ route('profile.update') }}">

@csrf

<div class="card">

<div style="width:100%">

<label>Name</label>
<input type="text" name="name" value="{{ $user->name }}">

<label>Email</label>
<input type="email" name="email" value="{{ $user->email }}">

<label>Phone Number</label>
<input type="text" name="phone" value="{{ $user->phone }}">

<label>Address</label>
<textarea name="address">{{ $user->address }}</textarea>

<button class="btn">Update Profile</button>

</div>

</div>

</form>

<style>

input,textarea{
width:100%;
padding:10px;
margin-bottom:15px;
background:#111;
border:1px solid #333;
color:white;
}

</style>

@endsection