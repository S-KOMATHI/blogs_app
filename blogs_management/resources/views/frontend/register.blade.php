@extends('frontend.layouts.main')
@section('content')

    <div class="container">
        <h1>Create Account</h1>
        <p class="subtitle">Join us today</p>

        <form action="{{ route('register') }}" method="POST">
            @csrf
            <div class="form-group">
                <label for="registerName">Full Name</label>
                <input type="text"  value="{{ old('name') }}" name="name"id="registerName" placeholder="Enter your full name" required>
                <x-input-error :messages="$errors->get('name')" class="mt-2" />
            </div>

            <div class="form-group">
                <label for="registerEmail">Email Address</label>
                <input type="email" value="{{ old('email') }}"  name="email"id="registerEmail" placeholder="Enter your email" required>
                 <x-input-error :messages="$errors->get('email')" class="mt-2" />
            </div>

            <div class="form-group">
                <label for="registerPassword">Password</label>
                <input type="password" value="{{ old('password') }}" name="password" id="registerPassword" placeholder="Create a password" required minlength="6">
                <x-input-error :messages="$errors->get('password')" class="mt-2" />
            </div>

            <div class="form-group">
                <label for="registerConfirmPassword">Confirm Password</label>
                <input type="password" value="{{ old('password_confirmation') }}" name="password_confirmation" id="registerConfirmPassword" placeholder="Confirm your password" required>
                 <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
            </div>

            <div class="checkbox-group">
                <input type="checkbox" id="agreeTerms" >
                <label for="agreeTerms">I agree to the Terms & Conditions</label>
            </div>

            <button type="submit" class="btn">Create Account</button>
        </form>

        <div class="link-group">
            Already have an account? <a href="{{ route('login') }}">Login</a>
        </div>

        <div class="link-group" style="margin-top: 0.5rem;">
            <a href="{{ url('/') }}">← Back to Home</a>
        </div>
    </div>

@endsection



