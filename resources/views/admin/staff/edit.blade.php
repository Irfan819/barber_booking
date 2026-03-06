@extends('layouts.admin')

@section('content')

<h1 class="title">Edit Staff</h1>

<div class="form-box">

<form method="POST"
action="{{ route('admin.staff.update',$staff->id) }}">

@csrf
@method('PUT')

<label>Staff Name</label>
<input type="text"
name="name"
value="{{ $staff->name }}"
required>

<label>Rating</label>
<input type="number"
step="0.1"
name="rating"
value="{{ $staff->rating }}"
required>

<button class="btn-save">
Update Staff
</button>

</form>

</div>

<style>

.title{
margin-bottom:25px;
}

.form-box{
background:#111;
border:1px solid #222;
padding:30px;
border-radius:10px;
max-width:500px;
}

label{
display:block;
margin-top:15px;
margin-bottom:5px;
color:#aaa;
}

input{
width:100%;
padding:10px;
background:#1a1a1a;
border:1px solid #333;
color:white;
border-radius:6px;
}

.btn-save{
margin-top:20px;
background:#AF6D1D;
border:none;
padding:10px 20px;
border-radius:8px;
color:white;
cursor:pointer;
}

.btn-save:hover{
background:#c77c21;
}

</style>

@endsection 