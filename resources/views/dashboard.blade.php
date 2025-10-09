@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<h1>Welcome, {{ auth()->user()->name }}</h1>
<p>You are logged in as <strong>{{ auth()->user()->role }}</strong></p>
@endsection