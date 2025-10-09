<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller {
  public function showLogin() { return view('admin.login'); }
  public function login(Request $r) {
    $credentials = $r->validate(['email'=>'required|email', 'password'=>'required']);
    if (Auth::attempt($credentials)) {
      $r->session()->regenerate();
      return redirect()->intended('/admin/dashboard');
    }
    return back()->withErrors(['email'=>'Invalid credentials']);
  }
  public function logout(Request $r) {
    Auth::logout();
    $r->session()->invalidate();
    return redirect('/admin/login');
  }
}
