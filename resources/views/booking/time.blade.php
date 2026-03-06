@extends('layouts.app')

@section('content')

<a href="{{ url()->previous() }}" class="back">← Back</a>

<h1>Select Date & Time</h1>

<div class="card">

<div>

<h3>{{ $service->name }}</h3>
<p>Barber: {{ $staff->name }}</p>
<p>Duration: {{ $service->duration }} mins</p>
<p>Price: RM {{ $service->price }}</p>

</div>

</div>


<form method="GET" action="{{ route('booking.payment', [$service->id, $staff->id]) }}">

<div class="card booking-box">

<label>Select Date</label>
<input 
    type="date" 
    name="date" 
    class="input-field"
    required
    min="{{ date('Y-m-d') }}"
    onkeydown="return false"
    >

<label>Select Time</label>
<select name="time" class="input-field" required>
<option value="">Choose time</option>

<option value="10:00">10:00 AM</option>
<option value="11:00">11:00 AM</option>
<option value="12:00">12:00 PM</option>
<option value="13:00">1:00 PM</option>
<option value="14:00">2:00 PM</option>
<option value="15:00">3:00 PM</option>
<option value="16:00">4:00 PM</option>
<option value="17:00">5:00 PM</option>
<option value="18:00">6:00 PM</option>
<option value="19:00">7:00 PM</option>

</select>

<button class="payment-btn">
Proceed To Payment
</button>

</div>

</form>


<style>



input,select{
width:100%;
padding:10px;
margin-top:8px;
margin-bottom:20px;
background:#111;
border:1px solid #333;
color:white;
}

.booking-box{
    display:flex;
    flex-direction:column;
    gap:20px;
}

.input-field{
    width:100%;
    padding:14px;
    border-radius:8px;
    border:1px solid #333;
    background:#0f0f0f;
    color:#fff;
    font-size:15px;
    transition:0.3s;
}

.input-field:focus{
    border-color:#AF6D1D;
    outline:none;
    box-shadow:0 0 0 1px #AF6D1D;
}

.payment-btn{
    margin-top:10px;
    width:220px;
    padding:12px;
    border-radius:30px;
    border:2px solid #AF6D1D;
    background:transparent;
    color:white;
    font-weight:600;
    cursor:pointer;
    transition:0.3s;
}

.payment-btn:hover{
    background:#AF6D1D;
    color:black;
}

input[type="date"]::-webkit-calendar-picker-indicator{
    filter: invert(1);
    cursor:pointer;
}
</style>

@endsection