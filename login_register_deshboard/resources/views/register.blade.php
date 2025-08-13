@extends('layout')

@section('title', 'Register')

@section('content')
<h3 class="mb-3">Create Account</h3>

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
    <div class="form-text">3-20 chars: letters, numbers, underscore</div>
  </div>
  <div class="mb-3">
    <label class="form-label">Password</label>
    <input class="form-control" type="password" name="password" required>
  </div>
  <div class="mb-3">
    <label class="form-label">Confirm Password</label>
    <input class="form-control" type="password" name="password_confirmation" required>
  </div>
  <div class="d-grid gap-2">
    <button class="btn btn-success" type="submit">Register</button>
    <a class="btn btn-outline-secondary" href="{{ route('login') }}">Back to Login</a>
  </div>
</form>
@endsection
