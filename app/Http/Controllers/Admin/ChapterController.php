<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\Novel;
use App\Models\Chapter;
use App\Models\MangaPage;
use Illuminate\Http\Request;

class ChapterController extends Controller {
  public function create(Novel $novel) { return view('admin.chapters.create', compact('novel')); }
  public function store(Request $r, Novel $novel) {
    $r->validate([
      'title'=>'nullable|string',
      'number'=>'required|integer',
      'type'=>'required|in:text,manga',
      'content'=>'nullable|string',
      'pages.*'=>'image|max:8192',
    ]);
    $chapter = $novel->chapters()->create($r->only(['title','number','content','type','published']));
    if ($r->hasFile('pages')) {
      foreach ($r->file('pages') as $i => $file) {
        $path = $file->store("uploads/manga/novel_{$novel->id}/chapter_{$chapter->id}", 'public');
        MangaPage::create(['chapter_id'=>$chapter->id,'path'=>$path,'position'=>$i]);
      }
    }
    return redirect("/admin/novels/{$novel->id}/chapters")->with('success','Chapter created');
  }
}
