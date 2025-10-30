@extends('frontend.layouts.main')
@section('content')

    <div class="container">
        <div class="hero">
            <div class="hero-icon">🚀</div>
            <h1>Welcome to MyApp</h1>
            <p class="subtitle">Your journey starts here</p>
        </div>

        <div class="nav-buttons">
            <a href="{{ route('login') }}" class="nav-btn">Login</a>
            <a href="{{ route('register') }}" class="nav-btn">Register</a>
        </div>

        <div class="divider">or explore</div>

        <p class="description">
            Discover amazing features and connect with others. Join our community today and experience something extraordinary.
        </p>
    </div>
@endsection

