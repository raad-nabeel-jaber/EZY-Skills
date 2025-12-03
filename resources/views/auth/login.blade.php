@extends('layouts.pagenavbar')

@section('content')
<div class="register-wrapper">
    <div class="register-box">
        
        
        <div class="register-left">
            <h2 class="register-title">
                <span>Welcome</span>
                <span>Back</span>
            </h2>

            <!-- Session Status -->
            @if (session('status'))
                <div class="mb-4 p-3 bg-green-100 border border-green-400 text-green-700 rounded">
                    {{ session('status') }}
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}" class="register-form">
                @csrf

                {{-- Email --}}
                <div>
                    <label for="email">Email Address</label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username">
                    @error('email')
                        <div class="text-red-500 text-xs mt-1">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Password --}}
                <div>
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" required autocomplete="current-password">
                    @error('password')
                        <div class="text-red-500 text-xs mt-1">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Remember me --}}
                <div class="remember-wrapper">
                    <input type="checkbox" id="remember_me" name="remember" class="register-checkbox">
                    <label for="remember_me">Remember Me</label>
                </div>

                {{-- Submit button --}}
                <button type="submit" class="register-btn">Sign In</button>

                {{-- Forgot Password --}}
                <div class="register-login-link">
                    @if (Route::has('password.request'))
                        <a href="{{ route('password.request') }}">Forgot your password?</a>
                    @endif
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

                {{-- Register Link --}}
                <div class="register-login-link">
                    <a href="{{ route('register') }}">Don't have an account? Register Here</a>
                </div>

                {{-- Terms --}}
                <p class="terms">
                    By continuing, you agree to the Terms of Service and Privacy Policy
                </p>
            </form>
        </div>

        {{-- Right Side Image --}}
        <div class="register-right">
            <img src="{{ asset('img/log/Frame.png') }}" alt="Login Illustration" class="register-image">
        </div>

    </div>
</div>

@endsection
