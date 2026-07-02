@extends('layouts.blank')

@section('content')
<div class="box">
    <div class="logo-container">
    </div>
    <h1 class="welcome-title">Welcome to Activities Report Management System</h1>
    <p class="welcome-desc">Please login to continue</p>
    <div class="button-container">
        <a href="{{ route('login') }}" class="login-btn">Login</a>
        <a href="{{ route('register') }}" class="register-btn">Register</a>
    </div>
</div>
@endsection
