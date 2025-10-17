@extends('layouts.app')

@section('title','Register')

@section('content')
<h1>Register</h1>
@if(session('success'))<p style="color:green">{{ session('success') }}</p>@endif
<form action="{{ route('register') }}" method="POST">
    @csrf
    <label>Name:</label>
    <input type="text" name="name" value="{{ old('name') }}">
    @error('name')<p style="color:red">{{ $message }}</p>@enderror

    <label>Email:</label>
    <input type="email" name="email" value="{{ old('email') }}">
    @error('email')<p style="color:red">{{ $message }}</p>@enderror

    <label>Password:</label>
    <input type="password" name="password">
    @error('password')<p style="color:red">{{ $message }}</p>@enderror

    <label>Confirm Password:</label>
    <input type="password" name="password_confirmation">

    <button type="submit">Register</button>
</form>
@endsection
