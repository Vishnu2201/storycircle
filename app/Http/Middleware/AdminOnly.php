<?php
namespace App\Http\Middleware;
use Closure;
class AdminOnly {
  public function handle($request, Closure $next) {
    if (!auth()->check() || auth()->user()->role !== 'admin') {
      return redirect('/admin/login');
    }
    return $next($request);
  }
}
