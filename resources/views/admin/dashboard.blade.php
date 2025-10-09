@extends('layouts.app')

@section('title', 'Admin Dashboard')

@section('content')
<h1>Welcome, {{ auth()->user()->name }}!</h1>
<h2>This is the Admin Dashboard</h2>
@endsection