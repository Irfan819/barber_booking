@extends('layouts.admin')

@section('content')

<h1 class="title">Bookings Management</h1>

<div class="table-container">

<table>

<thead>
<tr>
<th>User</th>
<th>Service</th>
<th>Staff</th>
<th>Date</th>
<th>Time</th>

<th>Action</th>
</tr>
</thead>

<tbody>

@foreach($bookings as $booking)

<tr>

<td>{{ $booking->user->name }}</td>

<td>{{ $booking->service->name }}</td>

<td>{{ $booking->staff->name }}</td>

<td>{{ $booking->booking_date }}</td>

<td>{{ $booking->booking_time }}</td>



<td>

<form method="POST" action="{{ route('admin.bookings.updateStatus', $booking->id) }}" class="action-form">

@csrf

<select name="status">

<option value="Pending">Pending</option>
<option value="Approved">Approved</option>
<option value="Completed">Completed</option>
<option value="Cancelled">Cancelled</option>

</select>

<button type="submit" class="btn-update">
Update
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
margin-bottom:25px;
}

.table-container{
background:#111;
border:1px solid #222;
border-radius:10px;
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
text-align:left;
padding:15px;
font-size:14px;
color:#aaa;
}

td{
padding:15px;
border-top:1px solid #222;
}

tr:hover{
background:#1a1a1a;
}

.badge{
padding:5px 12px;
border-radius:20px;
font-size:12px;
font-weight:600;
}

.pending{
background:#3a2a00;
color:#f5b301;
}

.approved{
background:#0d3d2e;
color:#38ef7d;
}

.completed{
background:#0a2a4d;
color:#4dabff;
}

.cancelled{
background:#3d0d0d;
color:#ff6b6b;
}

.action-form{
display:flex;
gap:10px;
align-items:center;
}

select{
background:#111;
border:1px solid #333;
color:#fff;
padding:6px 10px;
border-radius:6px;
}

.btn-update{
background:#AF6D1D;
border:none;
padding:7px 14px;
border-radius:6px;
color:white;
cursor:pointer;
}

.btn-update:hover{
background:#c77c21;
}

</style>

@endsection