<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PublicController;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\NovelController;
use App\Http\Controllers\Admin\ChapterController;

Route::get('/', [PublicController::class,'index'])->name('home');
Route::get('/novel/{slug}', [PublicController::class,'showNovel'])->name('novel.show');
Route::get('/novel/{slug}/chapter/{chapter}', [PublicController::class,'showChapter'])->name('chapter.show');

Route::get('/admin/login', [AuthController::class,'showLogin']);
Route::post('/admin/login', [AuthController::class,'login']);
Route::post('/admin/logout', [AuthController::class,'logout']);

Route::middleware(['auth'])->group(function () {
  Route::get('/admin/dashboard', function(){ return view('admin.dashboard'); });
  Route::resource('/admin/novels', NovelController::class)->except(['show','destroy']);
  Route::get('/admin/novels/{novel}/chapters/create', [ChapterController::class,'create']);
  Route::post('/admin/novels/{novel}/chapters', [ChapterController::class,'store']);
  Route::match(['get','post'],'/admin/settings', [NovelController::class,'settings']);
});



// Pre-published Breeze-like auth routes (added by assistant)
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

Route::get('/test', function(){ return view('test'); })->name('test');

// Show login form
Route::get('/login', function(){ return view('auth.login'); })->name('login');
Route::post('/login', function(Request $request){
    $credentials = $request->validate(['email'=>'required|email','password'=>'required']);
    if (!Auth::attempt($credentials)) {
        throw ValidationException::withMessages(['email'=>['Invalid credentials.']]);
    }
    $request->session()->regenerate();
    return redirect()->intended('/dashboard');
})->name('login.post');

// Logout
Route::post('/logout', function(Request $request){
    Auth::logout();
    $request->session()->invalidate();
    $request->session()->regenerateToken();
    return redirect('/');
})->name('logout');

// Register
Route::get('/register', function(){ return view('auth.register'); })->name('register');
Route::post('/register', function(Request $request){
    $data = $request->validate(['name'=>'required','email'=>'required|email|unique:users,email','password'=>'required|min:6']);
    $user = User::create(['name'=>$data['name'],'email'=>$data['email'],'password'=>Hash::make($data['password'])]);
    Auth::login($user);
    return redirect('/dashboard');
})->name('register.post');

// Dashboard (protected)
Route::get('/dashboard', function(){
    return view('dashboard.index');
})->middleware('auth')->name('dashboard');
