@extends('layouts.app')

@section('title', 'User Dashboard')

@section('content')
<h1>Welcome, {{ auth()->user()->name }}!</h1>
<h2>This is the User Dashboard</h2>
@endsection