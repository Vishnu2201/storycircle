@extends('layouts.app')
@section('title','Dashboard')
@section('content')
<div class="card">
  <h1>Dashboard</h1>
  <p>Welcome, {{ auth()->user()->name }} — this is your dashboard.</p>
  <p><a href="/admin/dashboard">Go to Admin Dashboard</a></p>
</div>
@endsection
