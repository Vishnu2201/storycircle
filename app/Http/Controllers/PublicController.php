<?php
namespace App\Http\Controllers;
use App\Models\Novel;
use App\Models\Chapter;
use App\Models\Setting;
use Illuminate\Http\Request;

class PublicController extends Controller {
  public function index() {
    $novels = Novel::where('published',true)->withCount('chapters')->latest()->paginate(12);
    $siteName = Setting::get('site_name','StoryCircle');
    return view('public.index', compact('novels','siteName'));
  }
  public function showNovel($slug) {
    $novel = Novel::where('slug',$slug)->with('chapters')->firstOrFail();
    $siteName = Setting::get('site_name','StoryCircle');
    return view('public.novel', compact('novel','siteName'));
  }
  public function showChapter($novelSlug, $chapterId) {
    $novel = Novel::where('slug',$novelSlug)->firstOrFail();
    $chapter = $novel->chapters()->where('id',$chapterId)->firstOrFail();
    $adsense = env('ADSENSE_CLIENT_ID');
    return view('public.chapter', compact('novel','chapter','adsense'));
  }
}
