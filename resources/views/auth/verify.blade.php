@extends('layouts.auth')

@section('content')

<style>
.verify-title {
    font-size: 24px;
    font-weight: 600;
    text-align: center;
    margin-bottom: 15px;
}

.verify-text {
    text-align: center;
    font-size: 14px;
    color: #aaa;
    margin-bottom: 25px;
}

.btn-resend {
    width: 100%;
    padding: 10px;
    border: 2px solid #AF6D1D;
    border-radius: 25px;
    background: none;
    color: #fff;
    font-weight: 600;
    cursor: pointer;
    transition: 0.3s;
}

.btn-resend:hover {
    background: #AF6D1D;
}
</style>

<div>

    <div class="verify-title">Verify Your Email</div>

    <div class="verify-text">
        A verification link has been sent to your email address.
        Please check your inbox before continuing.
    </div>

    @if (session('resent'))
        <div style="color:#4CAF50; text-align:center; margin-bottom:15px;">
            Verification link resent successfully.
        </div>
    @endif

    <form method="POST" action="{{ route('verification.resend') }}">
        @csrf
        <button type="submit" class="btn-resend">
            Resend Verification Email
        </button>
    </form>

</div>

@endsection