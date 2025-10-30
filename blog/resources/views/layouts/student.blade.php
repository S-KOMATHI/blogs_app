@extends('layouts.app')

@section('title', 'Students')

@section('content')


@push('styles')

<style>

    .message{
        color: rgb(128, 15, 0);
        border: 2px solid black;
        width: 200px;
         background-color: green;
    }
    </style>

@endpush


<h1 class="page-title">Student Details</h1>

@if (session('success'))

<div class="message"> {{ (session('success')) }}</div>

@endif


<form action="{{ route('add.blog') }}" method="post">
    @csrf
   <label>name:</label> <input type="text" name="name" placeholder="Enter a name">
  <label>Email:</label>  <input type="text" name="email" placeholder="Enter a email">
   <label>register number:</label> <input type="text" name="regnum" >
  <button type="submit">submit</button>
</form>

<div class="student-container">
    @foreach ($student as $komathi)
        <div class="student-card">
            <div class="info-box"><label>Name:</label> {{ $komathi->name }}</div>
            <div class="info-box"><label>Email:</label> {{ $komathi->email }}</div>
            <div class="info-box"><label>Register Number:</label> {{ $komathi->regnum }}</div>
        </div>
    @endforeach
</div>
<div>
  {{ $student->links() }}
</div>
@endsection


