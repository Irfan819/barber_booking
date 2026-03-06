@extends('layouts.app')

@section('content')

<div class="success-container">

<div class="success-card">

<div class="check-icon">✓</div>

<h1>Booking Confirmed</h1>

<p>Your appointment has been successfully scheduled. Please come at the right time! Thank You</p>

</div>



<div class="receipt-card">

<h2>Booking Receipt</h2>

<div class="receipt-row">
<span>Service</span>
<span>{{ $booking->service->name }}</span>
</div>

<div class="receipt-row">
<span>Barber</span>
<span>{{ $booking->staff->name }}</span>
</div>

<div class="receipt-row">
<span>Date</span>
<span>{{ $booking->booking_date }}</span>
</div>

<div class="receipt-row">
<span>Time</span>
<span>{{ $booking->booking_time }}</span>
</div>

<div class="receipt-row total">
<span>Total Paid</span>
<span>RM {{ $booking->service->price }}</span>
</div>

</div>


<a href="{{ route('home') }}" class="home-btn">
Back To Home
</a>

</div>



<style>

.success-container{
max-width:700px;
margin:80px auto;
text-align:center;
}

.success-card{
background:#121212;
border:1px solid #222;
border-radius:20px;
padding:50px;
margin-bottom:30px;
}

.check-icon{
font-size:60px;
color:#AF6D1D;
margin-bottom:15px;
}

.success-card h1{
margin-bottom:10px;
}

.success-card p{
color:#aaa;
}


/* receipt */

.receipt-card{
background:#161616;
border:1px solid #333;
border-radius:15px;
padding:30px;
text-align:left;
}

.receipt-card h2{
margin-bottom:20px;
color:#AF6D1D;
}

.receipt-row{
display:flex;
justify-content:space-between;
padding:10px 0;
border-bottom:1px solid #222;
}

.receipt-row.total{
font-weight:bold;
font-size:18px;
border-bottom:none;
color:#AF6D1D;
}


/* button */

.home-btn{
display:inline-block;
margin-top:30px;
padding:12px 28px;
border-radius:30px;
border:2px solid #AF6D1D;
color:white;
text-decoration:none;
transition:0.3s;
}

.home-btn:hover{
background:#AF6D1D;
color:black;
}

</style>

@endsection