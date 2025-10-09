@extends('layouts.app')
@section('title','Register')
@section('content')
<div class="card">
  <h1>Create account</h1>
  <form method="POST" action="{{ route('register') }}" class="form">
    @csrf
    <label for="name">Name</label>
    <input id="name" name="name" required>
    <label for="email">Email</label>
    <input id="email" type="email" name="email" required>
    <label for="password">Password</label>
    <input id="password" type="password" name="password" required>
    <button type="submit">Register</button>
  </form>
  <p style="margin-top:12px;color:var(--muted)">Already registered? <a href="{{ route('login') }}">Login</a></p>
</div>
@endsection
