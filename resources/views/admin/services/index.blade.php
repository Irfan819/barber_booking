@extends('layouts.admin')

@section('content')

<h1 class="title">Services Management</h1>

<a href="{{ route('admin.services.create') }}" class="btn-add">
+ Add New Service
</a>

<div class="table-box">

<table>

<thead>
<tr>
<th>Name</th>
<th>Price</th>
<th>Duration</th>
<th>Action</th>
</tr>
</thead>

<tbody>

@foreach($services as $service)

<tr>

<td>{{ $service->name }}</td>

<td>RM {{ $service->price }}</td>

<td>{{ $service->duration }} mins</td>

<td class="action">

<a href="{{ route('admin.services.edit',$service->id) }}" class="btn-edit">
Edit
</a>

<form method="POST"
action="{{ route('admin.services.destroy',$service->id) }}"
onsubmit="return confirm('Delete this service?')">

@csrf
@method('DELETE')

<button class="btn-delete">
Delete
</button>

</form>

</td>

</tr>

@endforeach

</tbody>

</table>

</div>

<style>

.title{
margin-bottom:20px;
}

.btn-add{
display:inline-block;
background:#AF6D1D;
padding:10px 18px;
border-radius:8px;
margin-bottom:20px;
text-decoration:none;
color:white;
}

.btn-add:hover{
background:#c77c21;
}

.table-box{
background:#111;
border-radius:10px;
border:1px solid #222;
overflow:hidden;
}

table{
width:100%;
border-collapse:collapse;
}

thead{
background:#1a1a1a;
}

th{
padding:15px;
text-align:left;
color:#aaa;
font-size:14px;
}

td{
padding:15px;
border-top:1px solid #222;
}

tr:hover{
background:#1a1a1a;
}

.action{
display:flex;
gap:10px;
}

.btn-edit{
background:#2d6cdf;
padding:6px 12px;
border-radius:6px;
color:white;
text-decoration:none;
}

.btn-delete{
background:#d13c3c;
border:none;
padding:6px 12px;
border-radius:6px;
color:white;
cursor:pointer;
}

</style>

@endsection