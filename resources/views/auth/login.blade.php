@extends('layouts.app')
@section('title','Login')
@section('content')
<div class="card">
  <h1>Login</h1>
  <form method="POST" action="{{ route('login') }}" class="form">
    @csrf
    <label for="email">Email</label>
    <input id="email" type="email" name="email" required autofocus>
    <label for="password">Password</label>
    <input id="password" type="password" name="password" required>
    <button type="submit">Login</button>
  </form>
  <p style="margin-top:12px;color:var(--muted)">No account? <a href="{{ route('register') }}">Register</a></p>
</div>
@endsection
