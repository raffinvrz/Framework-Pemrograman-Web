@extends('layouts.app')

@section('title','Dashboard')

@section('content')
<h1>Dashboard User</h1>
<p>Selamat datang {{ Auth::user()->name }}!</p>
@endsection
