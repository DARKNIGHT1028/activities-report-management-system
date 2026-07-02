@extends('layouts.blank')

@section('content')
<div class="login-container">
    @if(auth()->check() && !auth()->user()->hasVerifiedEmail())
        <div class="alert alert-warning">
            Please verify your email address before proceeding.
        </div>
        <form method="POST" action="{{ route('verification.resend') }}">
            @csrf
            <button type="submit" class="btn btn-link">Resend Verification Email</button>
        </form>
    @else
        <div class="login-header">
            <h1>Email Confirmation</h1>
        </div>
        <form method="POST" action="{{ route('identify.check') }}" class="login-form" id="identifyForm">
            @csrf
            <div class="form-group">
                <label for="email">Email</label>
                <input id="email" type="email" class="@error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" required autocomplete="email" autofocus placeholder="Enter your email">
                @error('email')
                    <span class="error-message">{{ $message }}</span>
                @enderror
            </div>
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
                <span>Email Confirmation</span>
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                    <path fill-rule="evenodd" d="M5 9V7a5 5 0 0110 0v2a2 2 0 012 2v5a2 2 0 01-2 2H5a2 2 0 01-2-2v-5a2 2 0 012-2zm8-2v2H7V7a3 3 0 016 0z" clip-rule="evenodd" />
                </svg>
            </button>
        </form>
    @endif
</div>
@endsection