@extends('layouts.auth')

@section('content')

<style>
.auth-title {
    font-size: 28px;
    font-weight: 600;
    margin-bottom: 10px;
    text-align: center;
}

.auth-subtitle {
    font-size: 14px;
    color: #aaa;
    margin-bottom: 30px;
    text-align: center;
}

.input-group {
    margin-bottom: 20px;
}

.input-group label {
    font-size: 13px;
    color: #ccc;
    display: block;
    margin-bottom: 6px;
}

.input-group input {
    width: 100%;
    padding: 10px;
    background: #111;
    border: 1px solid #333;
    border-radius: 6px;
    color: #fff;
}

.input-group input:focus {
    border-color: #AF6D1D;
    outline: none;
}

.btn-login {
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

.btn-login:hover {
    background: #AF6D1D;
}

.auth-links {
    margin-top: 20px;
    text-align: center;
    font-size: 14px;
}

.auth-links a {
    color: #AF6D1D;
    text-decoration: none;
}

.auth-links a:hover {
    text-decoration: underline;
}

.error-text {
    color: #ff4d4d;
    font-size: 12px;
    margin-top: 5px;
}
</style>

<div>

    <div class="auth-title">Login</div>
    <div class="auth-subtitle">Access your TrimTime account</div>

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <div class="input-group">
            <label>Email Address</label>
            <input type="email" name="email" value="{{ old('email') }}" required>

            @error('email')
                <div class="error-text">{{ $message }}</div>
            @enderror
        </div>

        <div class="input-group">
            <label>Password</label>
            <input type="password" name="password" required>

            @error('password')
                <div class="error-text">{{ $message }}</div>
            @enderror
        </div>

        <button type="submit" class="btn-login">
            Login
        </button>
    </form>

    <div class="auth-links">
        @if (Route::has('password.request'))
            <div>
                <a href="{{ route('password.request') }}">
                    Forgot your password?
                </a>
            </div>
        @endif

        <div style="margin-top:10px;">
            Don’t have an account?
            <a href="{{ route('register') }}">
                Register here
            </a>
        </div>
    </div>

</div>

@endsection