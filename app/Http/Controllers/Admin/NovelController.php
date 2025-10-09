<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\Novel;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class NovelController extends Controller {
  public function index(){ $novels = Novel::latest()->paginate(20); return view('admin.novels.index', compact('novels')); }
  public function create(){ return view('admin.novels.create'); }
  public function store(Request $r){
    $r->validate([
      'title'=>'required|string',
      'type'=>'required|in:novel,manga',
      'cover'=>'nullable|image|max:4096'
    ]);
    $data = $r->only(['title','summary','type','genre','published']);
    $data['slug'] = Str::slug($data['title']);
    if ($r->hasFile('cover')) {
      $path = $r->file('cover')->store('uploads/covers','public');
      $data['cover'] = $path;
    }
    $novel = Novel::create($data);
    return redirect('/admin/novels')->with('success','Novel created');
  }
  public function edit(Novel $novel) { return view('admin.novels.edit', compact('novel')); }
  public function update(Request $r, Novel $novel) {
    $data = $r->only(['title','summary','type','genre','published']);
    if ($r->hasFile('cover')) $data['cover'] = $r->file('cover')->store('uploads/covers','public');
    $novel->update($data);
    return redirect('/admin/novels')->with('success','Updated');
  }
  public function settings(Request $r) {
    if ($r->isMethod('post')) {
      Setting::updateOrCreate(['key'=>'site_name'], ['value'=>$r->input('site_name')]);
      Setting::updateOrCreate(['key'=>'adsense_client'], ['value'=>$r->input('adsense_client')]);
      return back()->with('success','Settings saved');
    }
    $siteName = Setting::get('site_name','StoryCircle');
    return view('admin.settings', compact('siteName'));
  }
}
