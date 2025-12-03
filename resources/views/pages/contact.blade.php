@extends('layouts.pagenavbar')

@section('css')
<link rel="stylesheet" href="{{ asset('css/contact.css') }}">
<style>
    .alert {
        padding: 15px 20px;
        margin-bottom: 20px;
        border-radius: 4px;
        text-align: center;
    }
    .alert-success {
        background-color: #d4edda;
        color: #155724;
        border: 1px solid #c3e6cb;
    }
    .alert-error {
        background-color: #f8d7da;
        color: #721c24;
        border: 1px solid #f5c6cb;
    }
</style>
@endsection

@section('title', 'contact')

@section('content')
<div class="bg-header">
    <h1>Contact Our Team</h1>
</div>

<div class="form-container">
    <div class="dots-decoration"></div>

    @if ($errors->any())
        <div class="alert alert-error">
            <ul style="list-style: none; padding: 0; margin: 0;">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <form method="POST" action="{{ route('contact.store') }}">
        @csrf
        <div class="form-grid">
            <div class="input-group">
                <label>Your name*</label>
                <input type="text" name="name" placeholder="Julia William" value="{{ old('name') }}" required>
            </div>
            
            <div class="input-group">
                <label>Contact email *</label>
                <input type="email" name="email" placeholder="you@example.com" value="{{ old('email') }}" required>
            </div>

            <div class="input-group">
                <label>Phone Number*</label>
                <input type="tel" name="phone" placeholder="+1 (555) 000-0000" value="{{ old('phone') }}">
            </div>

            <div class="input-group">
                <label>Issue Related to *</label>
                <select name="issue_type" required>
                    <option value="">Select an option</option>
                    <option value="Course Structure" {{ old('issue_type') == 'Course Structure' ? 'selected' : '' }}>Course Structure</option>
                    <option value="Payment Failure" {{ old('issue_type') == 'Payment Failure' ? 'selected' : '' }}>Payment Failure</option>
                    <option value="Technical Issue" {{ old('issue_type') == 'Technical Issue' ? 'selected' : '' }}>Technical Issue</option>
                    <option value="Other" {{ old('issue_type') == 'Other' ? 'selected' : '' }}>Other</option>
                </select>
            </div>
        </div>

        <div class="input-group">
            <label>Your message*</label>
            <textarea name="message" placeholder="Type your message...." required>{{ old('message') }}</textarea>
        </div>

        <p class="disclaimer">
            By submitting this form you agree to our <a href="#">terms and conditions</a> and our <a href="#">Privacy Policy</a> which explains how we may collect, use and disclose your personal information including to third parties.
        </p>

        <button type="submit" class="btn-submit">Send</button>
    </form>
</div>
@endsection

@section('script')
@endsection