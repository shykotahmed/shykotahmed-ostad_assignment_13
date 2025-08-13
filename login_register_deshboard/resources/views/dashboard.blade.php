@extends('layout')

@section('title', 'Dashboard')

@section('content')
<h3 class="mb-3">Welcome, {{ $username }} 🎉</h3>
<p class="mb-4">This is your dashboard. Only logged-in users can see this page.</p>
<a class="btn btn-outline-danger" href="{{ route('logout') }}">Logout</a>
@endsection
