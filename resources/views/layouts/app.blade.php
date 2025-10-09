<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>{{ config('app.name', 'StoryCircle') }} - @yield('title')</title>
<link rel="stylesheet" href="{{ asset('css/dark.css') }}">
</head>
<body>
<nav class="nav">
  <div class="container">
    <a class="brand" href="{{ url('/') }}">{{ config('app.name','StoryCircle') }}</a>
    <div class="links">
      @guest
        <a href="{{ route('login') }}">Login</a>
        <a href="{{ route('register') }}">Register</a>
      @else
        <a href="{{ route('dashboard') }}">Dashboard</a>
        <form method="POST" action="{{ route('logout') }}" style="display:inline">@csrf<button class="btn-link">Logout</button></form>
      @endguest
    </div>
  </div>
</nav>

<main class="container">
  @yield('content')
</main>

<footer class="footer">
  <div class="container">© {{ date('Y') }} {{ config('app.name','StoryCircle') }}</div>
</footer>
</body>
</html>
