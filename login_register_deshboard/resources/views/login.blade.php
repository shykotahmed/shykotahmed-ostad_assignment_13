@extends('layout')

@section('title', 'Login')

@section('content')
<h3 class="mb-3">Login</h3>

@if ($errors->any())
  <div class="alert alert-danger">{{ implode(', ', $errors->all()) }}</div>
@endif

@if (session('success'))
  <div class="alert alert-success">{{ session('success') }}</div>
@endif

<form method="post" novalidate>
  @csrf
  <div class="mb-3">
    <label class="form-label">Username</label>
    <input class="form-control" type="text" name="username" value="{{ old('username') }}" required>
  </div>
  <div class="mb-3">
    <label class="form-label">Password</label>
    <input class="form-control" type="password" name="password" required>
  </div>
  <div class="d-grid gap-2">
    <button class="btn btn-primary" type="submit">Login</button>
    <a class="btn btn-outline-secondary" href="{{ route('register') }}">Create an account</a>
  </div>
</form>
@endsection
