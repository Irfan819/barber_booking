@extends('layouts.app')

@section('content')

<a href="{{ url()->previous() }}" class="back">← Back</a>

<h1>Payment</h1>


<div class="card booking-summary">

<div>
<h3>{{ $service->name }}</h3>

<p><strong>Barber:</strong> {{ $staff->name }}</p>
<p><strong>Date:</strong> {{ $date }}</p>
<p><strong>Time:</strong> {{ $time }}</p>

</div>

<div class="price-box">

<h2>RM {{ $service->price }}</h2>

</div>

</div>



<div class="payment-box">

<div class="payment-left">

<h2>Scan QR To Pay</h2>

<img src="{{ asset('image/payment/payment_QR.jpeg') }}" class="qr-img">

<p class="scan-text">
Scan the QR code and please show the 
payment receipt when you arrived.
</p>

</div>


<div class="payment-right">

<h3>DuitNow / TNG / Maybank QR</h3>

<p class="payment-note">
After completing the payment, click the button below.
</p>

<form method="POST" action="{{ route('booking.store') }}">

@csrf

<input type="hidden" name="service_id" value="{{ $service->id }}">
<input type="hidden" name="staff_id" value="{{ $staff->id }}">
<input type="hidden" name="date" value="{{ $date }}">
<input type="hidden" name="time" value="{{ $time }}">

<button class="pay-btn">
I Have Paid
</button>

</form>

</div>

</div>



<style>

/* booking summary */

.booking-summary{
display:flex;
justify-content:space-between;
align-items:center;
background:#161616;
border:1px solid #222;
border-radius:12px;
padding:25px;
margin-bottom:30px;
}

.price-box h2{
color:#AF6D1D;
}


/* payment layout */

.payment-box{
display:flex;
justify-content:space-between;
align-items:center;
padding:30px;
border:1px solid #AF6D1D;
border-radius:18px;
background:#121212;
gap:40px;
}


/* left */

.payment-left{
display:flex;
flex-direction:column;
align-items:center;
gap:15px;
}

.qr-img{
width:200px;
background:white;
padding:10px;
border-radius:10px;
}

.scan-text{
font-size:14px;
color:#aaa;
}


/* right */

.payment-right{
display:flex;
flex-direction:column;
align-items:flex-end;
gap:15px;
text-align:right;
}

.payment-note{
font-size:14px;
color:#aaa;
}


/* button */

.pay-btn{
padding:12px 30px;
border-radius:30px;
border:2px solid #AF6D1D;
background:transparent;
color:white;
font-weight:600;
cursor:pointer;
transition:0.3s;
}

.pay-btn:hover{
background:#AF6D1D;
color:black;
}


.back{
color:#aaa;
text-decoration:none;
display:inline-block;
margin-bottom:20px;
}

</style>


@endsection