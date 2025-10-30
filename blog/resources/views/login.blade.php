
@extends('layouts.app')
@section('content')

@section('title','login')

    <h1>
        login page
    </h1>
    <form>
    <input type="email" name="email" placeholder="Enter your email" required><br><br>
    <input type="password" name="password" placeholder="Enter your password" required><br><br>
    <button type="submit">Login</button>
</form>


@endsection
