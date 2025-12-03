@extends('layouts.pagenavbar')

@section('content')
<div class="register-wrapper">
    <div class="register-box">
        
        {{-- Left side (Form) --}}
        <div class="register-left">
            <h2 class="register-title">
                <span>Create</span>
                <span>Account</span>
            </h2>

            <form method="POST" action="{{ route('register') }}" class="register-form">
                @csrf

                {{-- Name --}}
                <div>
                    <label for="name">Full Name</label>
                    <input type="text" id="name" name="name" value="{{ old('name') }}" required autofocus autocomplete="name">
                    @error('name')
                        <div class="text-red-500 text-xs mt-1">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Email --}}
                <div>
                    <label for="email">Email Address</label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}" required autocomplete="username">
                    @error('email')
                        <div class="text-red-500 text-xs mt-1">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Password --}}
                <div>
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" required autocomplete="new-password">
                    @error('password')
                        <div class="text-red-500 text-xs mt-1">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Confirm Password --}}
                <div>
                    <label for="password_confirmation">Confirm Password</label>
                    <input type="password" id="password_confirmation" name="password_confirmation" required autocomplete="new-password">
                    @error('password_confirmation')
                        <div class="text-red-500 text-xs mt-1">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Remember me --}}
                <div class="remember-wrapper">
                    <input type="checkbox" id="remember" class="register-checkbox">
                    <label for="remember">Remember Me</label>
                </div>

                {{-- Submit button --}}
                <button type="submit" class="register-btn">Create Account</button>

                {{-- Already Registered --}}
                <div class="register-login-link">
                    <a href="{{ route('login') }}">Already Created? Login Here</a>
                </div>

                {{-- Divider --}}
                <div class="register-divider">
                    <span></span>
                    <p>or</p>
                    <span></span>
                </div>

                {{-- Social Buttons --}}
                <div class="social-row">
                    <button type="button" class="social-btn">
                        <img src="{{ asset('img/icons/google.png') }}" alt="Google"> Sign In
                    </button>
                    <button type="button" class="social-btn facebook">
                        <img src="{{ asset('img/icons/facebook.png') }}" alt="Facebook"> Sign In
                    </button>
                    <button type="button" class="social-btn apple">
                        <img src="{{ asset('img/icons/apple.png') }}" alt="Apple"> Sign In
                    </button>
                </div>

                {{-- Terms --}}
                <p class="terms">
                    By continuing, you agree to the Terms of Service and Privacy Policy
                </p>
            </form>
        </div>

        {{-- Right Side Image --}}
        <div class="register-right">
            <img src="{{ asset('img/log/Frame.png') }}" alt="Register Illustration" class="register-image">
        </div>

    </div>
</div>

@endsection
