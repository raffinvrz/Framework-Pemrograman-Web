@extends('layouts.app')

@section('title','Login')

@section('content')
<h1>Login</h1>
@if($errors->any())<p style="color:red">{{ $errors->first() }}</p>@endif
<form action="{{ route('login') }}" method="POST">
    @csrf
    <label>Email:</label>
    <input type="email" name="email" value="{{ old('email') }}">
    <label>Password:</label>
    <input type="password" name="password">
    <button type="submit">Login</button>
</form>
@endsection
