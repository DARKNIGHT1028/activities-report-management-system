@extends('layouts.home')

@section('content')
<div class="login-container">
    <div class="login-header">
        <h1>Login Student</h1>
    </div>
    <div class="login-options">
        <button type="button" class="login-option" data-role="student" style="background: #2563eb; color: #fff; font-weight: 600; border: 1px solid #2563eb;">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" width="20" height="20">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
            </svg>
            Student
        </button>
        <a href="/admin/login" class="login-option" style="text-decoration: none;">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" width="20" height="20">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5.121 17.804A13.937 13.937 0 0112 16c2.5 0 4.847.655 6.879 1.804M15 10a3 3 0 11-6 0 3 3 0 016 0zm6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
            Admin
        </a>
    </div>
    <form method="POST" action="{{ route('login') }}" class="login-form" id="loginForm">
        @csrf
        <input type="hidden" name="role" id="role" value="student">
        <!-- Email Input -->
        <div class="form-group">
            <label for="email">Email</label>
            <input id="email" type="email" class="@error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" required autocomplete="email" autofocus placeholder="Enter your email">
            @error('email')
                <span class="error-message">{{ $message }}</span>
            @enderror
        </div>
        <!-- Password Input -->
        <div class="form-group">
            <label for="password">Password</label>
            <input id="password" type="password" class="@error('password') is-invalid @enderror" name="password" required autocomplete="current-password" placeholder="Enter your password">
            @error('password')
                <span class="error-message">{{ $message }}</span>
            @enderror
        </div>
        <!-- Remember Me -->
        <div class="remember-me-row">
            <input type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }} style="width: auto;">
            <label for="remember" style="margin: 0;">Remember Me</label>
        </div>
        <a href="{{ route('identify') }}" class="forgot-password forget-text">Forgot Your Password?</a>
        <!-- General Error Messages -->
        @if($errors->any())
            <div class="alert alert-danger">
                <ul>
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
        <!-- Submit Button -->
        <button type="submit" class="login-button">
            <span id="loginText">Login as Student</span>
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                <path fill-rule="evenodd" d="M5 9V7a5 5 0 0110 0v2a2 2 0 012 2v5a2 2 0 01-2 2H5a2 2 0 01-2-2v-5a2 2 0 012-2zm8-2v2H7V7a3 3 0 016 0z" clip-rule="evenodd" />
            </svg>
        </button>
    </form>
</div>
@endsection